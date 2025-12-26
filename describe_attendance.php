<?php
include 'config/db.php';
$result = $conn->query('DESCRIBE attendance_records');
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
}
$conn->close();
