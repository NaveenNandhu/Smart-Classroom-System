<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
require_once "config/db_connect.php";

$data = json_decode(file_get_contents("php://input"));

if (isset($data->subject) && isset($data->faculty) && isset($data->department) && isset($data->day) && isset($data->start_time) && isset($data->end_time)) {
    $subject = $conn->real_escape_string($data->subject);
    $faculty = $conn->real_escape_string($data->faculty);
    $dept = $conn->real_escape_string($data->department);
    $year = (int)$data->year;
    $section = $conn->real_escape_string($data->section);
    $classroom = $conn->real_escape_string($data->classroom);
    $day = $conn->real_escape_string($data->day);
    $start_time = $conn->real_escape_string($data->start_time);
    $end_time = $conn->real_escape_string($data->end_time);

    $stmt = $conn->prepare("INSERT INTO timetable (subject_name, faculty_name, department, year, section, classroom, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssisssss", $subject, $faculty, $dept, $year, $section, $classroom, $day, $start_time, $end_time);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Timetable entry added successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to add timetable entry"]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Incomplete data"]);
}
$conn->close();
?>
