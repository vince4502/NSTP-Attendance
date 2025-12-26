<?php
include "../config/db.php";

$component_id = intval($_GET['component_id'] ?? 1);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="full_attendance_report.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Date', 'Student ID', 'Name', 'Program', 'Professor', 'Status']);

$stmt = $conn->prepare("SELECT ar.attendance_date, s.student_id, s.name, s.program, p.name as professor, ar.status FROM attendance_records ar JOIN students s ON ar.student_id = s.id JOIN professors p ON ar.professor_id = p.id WHERE ar.component_id=? ORDER BY ar.attendance_date");
$stmt->bind_param("i", $component_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
$stmt->close();
$conn->close();
