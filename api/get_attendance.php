<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "config/db_connect.php";

$date_filter = isset($_GET['date']) ? $conn->real_escape_string($_GET['date']) : '';
$dept_filter = isset($_GET['department']) ? $conn->real_escape_string($_GET['department']) : '';

$query = "
    SELECT a.id, s.student_name as name, s.register_number, s.department, a.date, a.presence_status, a.start_window_detected, a.end_window_detected, cs.timetable_id, t.subject_name 
    FROM attendance a 
    JOIN students s ON a.student_id = s.id 
    JOIN classroom_sessions cs ON a.session_id = cs.id
    JOIN timetable t ON cs.timetable_id = t.id
    WHERE 1=1
";

if (!empty($date_filter)) {
    $query .= " AND a.date = '$date_filter'";
}
if (!empty($dept_filter)) {
    $query .= " AND s.department = '$dept_filter'";
}

$query .= " ORDER BY a.id DESC";

$result = $conn->query($query);
$attendance = [];

if ($result) {
    while($row = $result->fetch_assoc()) {
        $attendance[] = $row;
    }
}

echo json_encode(["status" => "success", "data" => $attendance]);
$conn->close();
?>
