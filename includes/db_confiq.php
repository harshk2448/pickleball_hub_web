<?php
$host = "localhost";
$user = "root";   // your MySQL username
$pass = "";       // your MySQL password (default empty for XAMPP)
$db   = "pickleball_hub";  // your database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
