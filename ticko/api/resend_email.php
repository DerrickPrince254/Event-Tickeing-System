<?php
header('Content-Type: application/json');
require_once '../db_connect.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

// In a real application, we would fetch the ticket details and send an email using mail() or PHPMailer.
// For this demo, we'll just simulate a success.

$data = json_decode(file_get_contents('php://input'), true);
// We might receive ticket_id in body or query param, but for now we just mock success.

// Simulate delay
sleep(1);

echo json_encode(['success' => true, 'message' => 'Email sent successfully']);
?>
