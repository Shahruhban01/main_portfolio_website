<?php
include "../db_connect.php";

// Get today's date
$today = date("Y-m-d");

// Get today's visitors
$sql = "SELECT visit_count FROM visitors WHERE visit_date = '$today'";
$result = $conn->query($sql);
$today_visitors = ($result->num_rows > 0) ? $result->fetch_assoc()['visit_count'] : 0;

// Get visitors in the last week
$sql = "SELECT SUM(visit_count) AS last_week_visitors FROM visitors WHERE visit_date >= DATE_SUB('$today', INTERVAL 7 DAY)";
$result = $conn->query($sql);
$last_week_visitors = ($result->num_rows > 0) ? $result->fetch_assoc()['last_week_visitors'] : 0;

// Get total visitors
$sql = "SELECT SUM(visit_count) AS total_visitors FROM visitors";
$result = $conn->query($sql);
$total_visitors = ($result->num_rows > 0) ? $result->fetch_assoc()['total_visitors'] : 0;

$conn->close();
?>
