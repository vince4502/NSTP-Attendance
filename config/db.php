<?php
$conn = new mysqli("localhost", "root", "", "nstp_db");
if ($conn->connect_error) {
    die("Database connection failed");
}
