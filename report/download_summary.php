<?php
include "../config/db.php";

$component_id = intval($_GET['component_id'] ?? 1);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="attendance_summary_monthly.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Month', 'Student ID', 'Name', 'Program', 'Professor', 'Status']);

$stmt = $conn->prepare("SELECT DATE_FORMAT(attendance_date, '%Y-%m') as month, s.student_id, s.name, s.program, p.name as professor, ar.status, COUNT(*) as total FROM attendance_records ar JOIN students s ON ar.student_id = s.id JOIN professors p ON ar.professor_id = p.id WHERE ar.component_id=? GROUP BY month, s.student_id, p.name ORDER BY month");
$stmt->bind_param("i", $component_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
$stmt->close();
$conn->close();
