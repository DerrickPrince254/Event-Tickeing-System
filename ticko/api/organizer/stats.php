<?php
header('Content-Type: application/json');
session_start();
require_once '../../db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Get total tickets sold for this organizer's events
    // Assuming we have a tickets table linked to events
    // tickets -> event_id -> events.organizer_id
    
    $sql = "
        SELECT 
            COUNT(t.id) as total_tickets,
            COALESCE(SUM(e.price), 0) as total_revenue
        FROM tickets t
        JOIN events e ON t.event_id = e.id
        WHERE e.organizer_id = ?
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Mock trends data for now
    $trends = [
        'Jan' => 10, 'Feb' => 25, 'Mar' => 15, 'Apr' => 40, 'May' => 30, 'Jun' => 55
    ];

    echo json_encode([
        'success' => true, 
        'stats' => [
            'total_tickets' => $stats['total_tickets'],
            'total_revenue' => $stats['total_revenue'],
            'checked_in' => 0 // Placeholder
        ],
        'trends' => $trends
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
