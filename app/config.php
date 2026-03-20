<?php
$host = "db";
$user = "studentuser";
$password = "studentpass";
$database = "studentdb";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
