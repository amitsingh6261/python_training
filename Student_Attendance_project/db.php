<?php

$host = "localhost";
$db_username = "root";
$db_password = "root12345";
$db_name = "student_attendance";

$conn = new mysqli(
    $host,
    $db_username,
    $db_password,
    $db_name
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");