<?php
include 'config/db.php';
$result = $conn->query('SELECT * FROM users');
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo 'Email: ' . $row['email'] . ', Password: ' . $row['password'] . ', Role: ' . $row['role'] . PHP_EOL;
    }
} else {
    echo 'No users found.';
}
$conn->close();
