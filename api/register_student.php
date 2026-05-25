<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
require_once "config/db_connect.php";

$data = json_decode(file_get_contents("php://input"));

if (isset($data->name) && isset($data->register_number) && isset($data->department) && isset($data->year) && isset($data->face_encoding)) {
    $name = $conn->real_escape_string($data->name);
    $reg_no = $conn->real_escape_string($data->register_number);
    $dept = $conn->real_escape_string($data->department);
    $year = (int)$data->year;
    // face_encoding comes as base64 or JSON string of embedding
    $face_encoding = $conn->real_escape_string($data->face_encoding);

    $stmt = $conn->prepare("INSERT INTO students (student_name, register_number, department, year, face_encoding) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $name, $reg_no, $dept, $year, $face_encoding);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Student registered successfully"]);
    } else {
        if ($conn->errno == 1062) {
            echo json_encode(["status" => "error", "message" => "Register number already exists"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to register student"]);
        }
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Incomplete data"]);
}
$conn->close();
?>
