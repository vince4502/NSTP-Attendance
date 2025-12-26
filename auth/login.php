<?php
session_start();
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit();
}

$email = $_POST['email'];
$password = md5($_POST['password']);
$component_id = intval($_POST['component']);

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $_SESSION['role'] = $user['role'];
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['professor_id'] = $user['professor_id'];
    $_SESSION['component_id'] = $component_id;
    if ($user['role'] === 'admin') {
        header("Location: ../admin/admin.php");
    } else {
        $redirect = "../attendance/attendance.php?component_id=$component_id";
    }
    echo json_encode(['status' => 'success', 'redirect' => $redirect]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid login']);
}
$stmt->close();
$conn->close();
