<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "hotelDB";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

// Function to sanitize input
function clean_input($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($data))));
}

// Get today's date
function getToday() {
    return date('Y-m-d');
}
?>