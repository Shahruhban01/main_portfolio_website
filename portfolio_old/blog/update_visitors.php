<?php
include "db_connect.php";

// Get today's date
$today = date("Y-m-d");

// Check if there is an entry for today
$sql = "SELECT * FROM visitors WHERE visit_date = '$today'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // If there's an entry for today, increment the visit count
    $sql = "UPDATE visitors SET visit_count = visit_count + 1 WHERE visit_date = '$today'";
} else {
    // If there's no entry for today, create a new entry
    $sql = "INSERT INTO visitors (visit_date, visit_count) VALUES ('$today', 1)";
}

if ($conn->query($sql) === TRUE) {
    echo "Visitor count updated successfully";
} else {
    echo "Error updating visitor count: " . $conn->error;
}

$conn->close();
?>
