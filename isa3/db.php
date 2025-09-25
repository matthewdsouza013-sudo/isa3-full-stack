<?php
$host = "localhost";
$user = "root";   // default XAMPP user
$pass = "";       // default is empty
$dbname = "football_quiz";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
