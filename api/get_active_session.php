<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "config/db_connect.php";

$current_time = date("H:i:s");
$current_date = date("Y-m-d");
$day_of_week = date("l");

// Find a timetable entry that is currently active
// We consider it active 15 mins before start to the end time
$query = "
    SELECT t.* 
    FROM timetable t
    WHERE t.day_of_week = ? 
    AND ? BETWEEN SUBTIME(t.start_time, '00:15:00') AND t.end_time
    LIMIT 1
";

$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $day_of_week, $current_time);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $timetable = $result->fetch_assoc();
    $timetable_id = $timetable['id'];

    // Check if session exists for today
    $session_check = $conn->prepare("SELECT id, status FROM classroom_sessions WHERE timetable_id = ? AND session_date = ?");
    $session_check->bind_param("is", $timetable_id, $current_date);
    $session_check->execute();
    $session_result = $session_check->get_result();

    if ($session_result->num_rows == 0) {
        // Create new session
        $create_session = $conn->prepare("INSERT INTO classroom_sessions (timetable_id, session_date, status) VALUES (?, ?, 'Active')");
        $create_session->bind_param("is", $timetable_id, $current_date);
        $create_session->execute();
        $session_id = $create_session->insert_id;
        $status = 'Active';
    } else {
        $session = $session_result->fetch_assoc();
        $session_id = $session['id'];
        $status = $session['status'];
    }

    echo json_encode([
        "status" => "success", 
        "data" => [
            "session_id" => $session_id,
            "session_status" => $status,
            "subject" => $timetable['subject_name'],
            "faculty" => $timetable['faculty_name'],
            "classroom" => $timetable['classroom'],
            "start_time" => $timetable['start_time'],
            "end_time" => $timetable['end_time'],
            "department" => $timetable['department'],
            "year" => $timetable['year'],
            "section" => $timetable['section']
        ]
    ]);
} else {
    echo json_encode(["status" => "success", "data" => null, "message" => "No active session at the moment."]);
}

$conn->close();
?>
