<?php
include 'config/db.php';
$password = md5('123');
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = 'faculty@nstp.edu'");
$stmt->bind_param("s", $password);
$stmt->execute();
echo "Updated faculty password.";
$stmt->close();
$conn->close();
