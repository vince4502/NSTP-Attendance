<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');

session_start();
include "../config/db.php";

$component_id = intval($_GET['component_id'] ?? $_SESSION['component_id'] ?? 1);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get component
    $stmt = $conn->prepare("SELECT * FROM nstp_components WHERE id=?");
    $stmt->bind_param("i", $component_id);
    $stmt->execute();
    $component = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$component) {
        http_response_code(404);
        echo json_encode(['error' => 'Component not found']);
        exit();
    }

    // Get professors
    $professors = [];
    $result = $conn->query("SELECT * FROM professors");
    while ($row = $result->fetch_assoc()) {
        $professors[] = $row;
    }

    // Total students
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM students WHERE component_id=?");
    $stmt->bind_param("i", $component_id);
    $stmt->execute();
    $totalStudents = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    // Summary
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM attendance_records WHERE component_id=?");
    $stmt->bind_param("i", $component_id);
    $stmt->execute();
    $total_records = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM attendance_records WHERE component_id=? AND status='Present'");
    $stmt->bind_param("i", $component_id);
    $stmt->execute();
    $present_count = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM attendance_records WHERE component_id=? AND status='Absent'");
    $stmt->bind_param("i", $component_id);
    $stmt->execute();
    $absent_count = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    echo json_encode([
        'component' => $component,
        'professors' => $professors,
        'totalStudents' => $totalStudents,
        'summary' => [
            'total_records' => $total_records,
            'present_count' => $present_count,
            'absent_count' => $absent_count
        ]
    ]);

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $professor_id = intval($input['professor_id']);
    $attendance_date = $input['attendance_date'];
    $attendance = $input['attendance'] ?? [];

    foreach ($attendance as $student_id => $status) {
        $student_id = intval($student_id);
        // Check if already exists
        $stmt = $conn->prepare("SELECT id FROM attendance_records WHERE student_id = ? AND attendance_date = ?");
        $stmt->bind_param("is", $student_id, $attendance_date);
        $stmt->execute();
        if ($stmt->get_result()->num_rows == 0) {
            $stmt->close();
            $subject = 'NSTP'; // or from component
            $stmt = $conn->prepare("INSERT INTO attendance_records (student_id, professor_id, component_id, subject, attendance_date, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiisss", $student_id, $professor_id, $component_id, $subject, $attendance_date, $status);
            $stmt->execute();
            $stmt->close();
        } else {
            $stmt->close();
        }
    }

    echo json_encode(['success' => true, 'message' => 'Attendance saved']);

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>