<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "config/db_connect.php";

$stats = [
    "total_students" => 0,
    "active_session" => null,
    "session_stats" => [
        "present" => 0,
        "partial" => 0,
        "absent" => 0
    ],
    "recent_logs" => []
];

// Total students
$result = $conn->query("SELECT COUNT(*) as count FROM students");
if ($result) {
    $row = $result->fetch_assoc();
    $stats["total_students"] = $row["count"];
}

// Active session info
$current_time = date("H:i:s");
$day_of_week = date("l");
$today = date("Y-m-d");

$s_query = "
    SELECT cs.id, t.subject_name, t.classroom, t.faculty_name, t.start_time, t.end_time 
    FROM classroom_sessions cs
    JOIN timetable t ON cs.timetable_id = t.id
    WHERE cs.session_date = '$today' AND cs.status = 'Active'
    LIMIT 1
";
$s_result = $conn->query($s_query);

if ($s_result && $s_result->num_rows > 0) {
    $session = $s_result->fetch_assoc();
    $stats["active_session"] = $session;
    $session_id = $session['id'];

    // Session stats
    $p_res = $conn->query("SELECT presence_status, COUNT(*) as count FROM attendance WHERE session_id = $session_id GROUP BY presence_status");
    while($p_row = $p_res->fetch_assoc()) {
        $status = strtolower($p_row['presence_status']);
        $stats["session_stats"][$status] = $p_row['count'];
    }

    // Recent face tracking logs for this session
    $l_query = "
        SELECT fl.id, s.student_name as name, s.register_number, fl.detected_time as time, fl.window_type, fl.confidence 
        FROM face_tracking_logs fl 
        JOIN students s ON fl.student_id = s.id 
        WHERE fl.session_id = $session_id
        ORDER BY fl.id DESC LIMIT 10
    ";
    $l_result = $conn->query($l_query);
    if ($l_result) {
        while($l_row = $l_result->fetch_assoc()) {
            $stats["recent_logs"][] = $l_row;
        }
    }
} else {
    // If no active session, show general recent logs
    $l_query = "
        SELECT fl.id, s.student_name as name, s.register_number, fl.detected_time as time, fl.window_type, fl.confidence 
        FROM face_tracking_logs fl 
        JOIN students s ON fl.student_id = s.id 
        ORDER BY fl.id DESC LIMIT 10
    ";
    $l_result = $conn->query($l_query);
    if ($l_result) {
        while($l_row = $l_result->fetch_assoc()) {
            $stats["recent_logs"][] = $l_row;
        }
    }
}

echo json_encode(["status" => "success", "data" => $stats]);
$conn->close();
?>
