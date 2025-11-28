<?php
// Prevent HTML errors from breaking JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
require_once '../db_connect.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);
$event_id = $data['event_id'] ?? null; // Fix: Get event_id from input
$quantity = $data['quantity'] ?? 1;
$payment_method = $data['payment_method'] ?? 'card';
$mpesa_phone = $data['mpesa_phone'] ?? null;

if (!$event_id) {
    echo json_encode(['success' => false, 'message' => 'Event ID is required']);
    exit;
}

try {
    // Check if event exists
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();

    if (!$event) {
        echo json_encode(['success' => false, 'message' => 'Event not found']);
        exit;
    }

    // --- Payment Processing (Mock) ---
    if ($payment_method === 'mpesa') {
        if (!$mpesa_phone) {
            echo json_encode(['success' => false, 'message' => 'M-Pesa phone number required']);
            exit;
        }
        // Simulate STK Push
        // In a real app, you'd call the M-Pesa API here
        // For now, we assume success
    }
    // ---------------------------------

    $generated_tickets = [];

    // Loop to create tickets based on quantity
    for ($i = 0; $i < $quantity; $i++) {
        // Generate unique ticket code
        $ticket_code = strtoupper(uniqid('TKT-'));
        
        // Assign a random seat (mock logic)
        $seat_row = chr(rand(65, 70)); // A-F
        $seat_num = rand(1, 50);
        $seat_label = $seat_row . $seat_num;

        // Create ticket
        $stmt = $pdo->prepare("INSERT INTO tickets (user_id, event_id, ticket_code, seat_label) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $event_id, $ticket_code, $seat_label]);
        
        $generated_tickets[] = $ticket_code;
    }

    // --- Send Notifications ---
    require_once 'services/NotificationService.php';
    $notifier = new NotificationService();
    
    // Get User Details
    $user_name = $_SESSION['user_name'] ?? 'Valued Customer';
    $user_email = $_SESSION['user_email'] ?? 'customer@example.com';
    $user_phone = $_SESSION['user_phone'] ?? '0712345678';

    $ticket_list_str = implode(', ', $generated_tickets);

    // 1. Send SMS
    $smsMessage = "Hello $user_name, your $quantity ticket(s) for Event #$event_id are confirmed! Codes: $ticket_list_str. See you there! - Tickify";
    $notifier->sendSMS($user_phone, $smsMessage);

    // 2. Send Email
    $emailSubject = "Your Tickets for Event #$event_id";
    $emailBody = "Dear $user_name,\n\nThank you for booking with Tickify.\nYour ticket codes are: $ticket_list_str.\n\nPlease find your tickets attached.\n\nBest,\nTickify Team";
    // Note: sendEmailWithPDF would need to be updated to handle multiple tickets, passing just the first code for now to avoid breaking it
    $notifier->sendEmailWithPDF($user_email, $emailSubject, $emailBody, ['ticket_code' => $generated_tickets[0]]);
    // --------------------------

    echo json_encode(['success' => true, 'message' => 'Tickets booked successfully', 'ticket_codes' => $generated_tickets]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
