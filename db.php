<?php
$host = "localhost";
$user = "root";  // Default XAMPP username
$password = "";  // Default XAMPP password (empty)
$database = "indoriyatra"; // Your database name

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

