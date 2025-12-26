<?php
include 'config/db.php';
$result = $conn->query('DESCRIBE students');
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
}
$conn->close();
?>