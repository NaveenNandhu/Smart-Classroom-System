<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
require_once "config/db_connect.php";

$data = json_decode(file_get_contents("php://input"));

if (isset($data->register_number) && isset($data->session_id)) {
    $reg_no = $conn->real_escape_string($data->register_number);
    $session_id = (int)$data->session_id;
    $confidence = isset($data->confidence) ? (float)$data->confidence : 0.99;
    $device_id = isset($data->device_id) ? $conn->real_escape_string($data->device_id) : 'ESP32-CAM-01';

    // Find student
    $stmt = $conn->prepare("SELECT id FROM students WHERE register_number = ?");
    $stmt->bind_param("s", $reg_no);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
        $student_id = $student['id'];
        $time = date("H:i:s");
        $date = date("Y-m-d");

        // Prevent duplicate tracking within the last 1 minute to avoid log bloat
        $check_stmt = $conn->prepare("SELECT id, detected_time FROM face_tracking_logs WHERE student_id = ? AND session_id = ? ORDER BY detected_time DESC LIMIT 1");
        $check_stmt->bind_param("ii", $student_id, $session_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        $can_log = true;
        if ($check_result->num_rows > 0) {
            $last_log = $check_result->fetch_assoc();
            $last_time = strtotime($last_log['detected_time']);
            $current_time = strtotime($time);
            
            // If less than 60 seconds
            if (($current_time - $last_time) < 60) {
                $can_log = false;
            }
        }

        if ($can_log) {
            // calculate time blocks
            // get session start and end time
            $s_query = $conn->prepare("SELECT t.start_time, t.end_time FROM classroom_sessions cs JOIN timetable t ON cs.timetable_id = t.id WHERE cs.id = ?");
            $s_query->bind_param("i", $session_id);
            $s_query->execute();
            $s_res = $s_query->get_result()->fetch_assoc();
            
            $start_ts = strtotime($s_res['start_time']);
            $end_ts = strtotime($s_res['end_time']);
            $curr_ts = strtotime($time);

            $window_type = 'Middle';
            // check if within first 15 mins
            if ($curr_ts <= $start_ts + (15 * 60)) {
                $window_type = 'Start';
            }
            // check if within last 15 mins
            else if ($curr_ts >= $end_ts - (15 * 60)) {
                $window_type = 'End';
            }

            // log the tracking event
            $insert_log = $conn->prepare("INSERT INTO face_tracking_logs (session_id, student_id, detected_time, window_type, confidence, device_id) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_log->bind_param("iissss", $session_id, $student_id, $time, $window_type, $confidence, $device_id);
            $insert_log->execute();

            // Update Attendance Table
            // Check if record exists for this session
            $a_check = $conn->prepare("SELECT id, start_window_detected, end_window_detected FROM attendance WHERE session_id = ? AND student_id = ?");
            $a_check->bind_param("ii", $session_id, $student_id);
            $a_check->execute();
            $a_res = $a_check->get_result();

            if ($a_res->num_rows == 0) {
                // Initial insertion
                $start_win = ($window_type == 'Start') ? 1 : 0;
                $end_win = ($window_type == 'End') ? 1 : 0;
                $presence = 'Partial';
                
                if ($start_win && $end_win) $presence = 'Present';

                $a_insert = $conn->prepare("INSERT INTO attendance (session_id, student_id, date, presence_status, start_window_detected, end_window_detected) VALUES (?, ?, ?, ?, ?, ?)");
                $a_insert->bind_param("iissii", $session_id, $student_id, $date, $presence, $start_win, $end_win);
                $a_insert->execute();
            } else {
                // Update existing record
                $row = $a_res->fetch_assoc();
                $start_win = $row['start_window_detected'] || ($window_type == 'Start');
                $end_win = $row['end_window_detected'] || ($window_type == 'End');
                $presence = 'Partial';
                
                if ($start_win && $end_win) $presence = 'Present';

                $a_update = $conn->prepare("UPDATE attendance SET presence_status = ?, start_window_detected = ?, end_window_detected = ? WHERE id = ?");
                $a_update->bind_param("siii", $presence, $start_win, $end_win, $row['id']);
                $a_update->execute();
            }

            echo json_encode(["status" => "success", "message" => "Logged face in $window_type block"]);
        } else {
            echo json_encode(["status" => "warning", "message" => "Skipping: already logged just now"]);
        }
        $check_stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "Whoops, student not found"]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Missing some data fields"]);
}
$conn->close();
?>
