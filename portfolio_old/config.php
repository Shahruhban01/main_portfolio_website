<?php
$servername = "localhost";
$username = "develope_main_blog";
$password = "rUHBAN@12";
$dbname = "develope_main_blog";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
