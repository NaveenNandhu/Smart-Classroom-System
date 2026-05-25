<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "config/db_connect.php";

$query = "SELECT * FROM timetable ORDER BY FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), start_time ASC";
$result = $conn->query($query);
$timetable = [];

if ($result) {
    while($row = $result->fetch_assoc()) {
        $timetable[] = $row;
    }
}

echo json_encode(["status" => "success", "data" => $timetable]);
$conn->close();
?>
