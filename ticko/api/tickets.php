<?php
header('Content-Type: application/json');
require_once '../db_connect.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("
        SELECT 
            t.id, 
            t.ticket_code as ticketCode, 
            t.status, 
            t.seat_label as seatLabel, 
            e.title as eventTitle, 
            e.date as eventDate, 
            e.venue, 
            e.price as ticketPrice
        FROM tickets t
        JOIN events e ON t.event_id = e.id
        WHERE t.user_id = ?
        ORDER BY t.purchase_date DESC
    ");
    $stmt->execute([$user_id]);
    $tickets = $stmt->fetchAll();

    // Add mock PDF URL
    foreach ($tickets as &$ticket) {
        $ticket['pdfUrl'] = '#'; // In a real app, this would be a link to generate PDF
    }

    echo json_encode(['success' => true, 'tickets' => $tickets]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
