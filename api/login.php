<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

session_start();
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'] ?? '';
$password = md5($input['password'] ?? '');
$component_id = intval($input['component'] ?? 1);

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Email and password required']);
    exit();
}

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

    $redirect = ($user['role'] === 'admin') ? "../admin/admin.php" : "../attendance/attendance.php?component_id=$component_id";

    echo json_encode([
        'success' => true,
        'user' => [
            'id' => $user['id'],
            'role' => $user['role'],
            'professor_id' => $user['professor_id']
        ],
        'component_id' => $component_id,
        'redirect' => $redirect
    ]);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid credentials']);
}

$stmt->close();
$conn->close();
?>