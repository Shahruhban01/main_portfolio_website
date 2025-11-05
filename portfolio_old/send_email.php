<?php
// Get the data sent from the JavaScript fetch request
$data = json_decode(file_get_contents('php://input'), true);

// Extract the public and local IP addresses
$public_ip = isset($data['public_ip']) ? $data['public_ip'] : 'N/A';
$local_ip = isset($data['local_ip']) ? $data['local_ip'] : 'N/A';

// Define the recipient email address
$to = "shahruhban01@gmail.com";  // Replace with the actual recipient email address

// Email subject and body
$subject = "Device IP Address Information";
$message = "Here are the details of the device IP addresses:\n\n";
$message .= "Public IP Address: " . $public_ip . "\n";
$message .= "Local IP Address: " . $local_ip . "\n";

// Email headers
$headers = "From: no-reply@example.com"; // Replace with a valid sender address
mail($to, $subject, $message, $headers);
/* Send the email
if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully!";
    } else {
        echo "Failed to send email.";
        }*/
        ?>