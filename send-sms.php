<?php
// API credentials from Africa's Talking
$username = "sandbox"; // replace with your AT username
$apiKey   = "YOUR_API_KEY"; // replace with your AT key

// Get JSON input from frontend
$data = json_decode(file_get_contents("php://input"), true);

// Validate input
if (!$data || !isset($data['phone']) || !isset($data['total'])) {
    echo "Error: Phone or total not provided";
    exit;
}

$phone = $data['phone'];
$total = $data['total'];

// Create message
$message = "Akumutima Market: You ordered items worth " . $total . " RWF. Please pay via Mobile Money.";

// For testing, just echo message first
echo "Payment request sent to " . $phone;

// Later, add actual SMS sending via Africa's Talking API here
?>
