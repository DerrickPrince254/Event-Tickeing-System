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
    // Fetch events for this organizer
    // Note: If organizer_id is NULL for some events (legacy), they won't show up here.
    $stmt = $pdo->prepare("SELECT * FROM events WHERE organizer_id = ? ORDER BY date DESC");
    $stmt->execute([$user_id]);
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'events' => $events]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
