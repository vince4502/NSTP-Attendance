<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include "../config/db.php";

$result = $conn->query("SELECT * FROM nstp_components");
$components = [];
while ($row = $result->fetch_assoc()) {
    $components[] = $row;
}

echo json_encode($components);
$conn->close();
?>