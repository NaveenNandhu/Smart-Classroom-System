<?php
require_once "config/db_connect.php";

$date_filter = isset($_GET['date']) ? $conn->real_escape_string($_GET['date']) : '';
$dept_filter = isset($_GET['department']) ? $conn->real_escape_string($_GET['department']) : '';

$query = "
    SELECT a.id, s.student_name, s.register_number, s.department, a.date, a.time, a.status, a.confidence 
    FROM attendance a 
    JOIN students s ON a.student_id = s.id 
    WHERE 1=1
";

if (!empty($date_filter)) {
    $query .= " AND a.date = '$date_filter'";
}
if (!empty($dept_filter)) {
    $query .= " AND s.department = '$dept_filter'";
}

$query .= " ORDER BY a.date DESC, a.time DESC";

$result = $conn->query($query);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="attendance_export_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, array('ID', 'Student Name', 'Register Number', 'Department', 'Date', 'Time', 'Status', 'Confidence'));

if ($result) {
    while($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

fclose($output);
$conn->close();
?>
