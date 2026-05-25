<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "config/db_connect.php";

$query = "SELECT id, student_name as name, register_number, department, year, created_at FROM students ORDER BY id DESC";
$result = $conn->query($query);
$students = [];

if ($result) {
    while($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

echo json_encode(["status" => "success", "data" => $students]);
$conn->close();
?>
