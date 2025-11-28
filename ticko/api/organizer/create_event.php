<?php
header('Content-Type: application/json');
session_start();
require_once '../../db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $date = $_POST['event_date'] ?? '';
    $venue = $_POST['venue'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['ticket_price'] ?? 0;
    $total_tickets = $_POST['total_tickets'] ?? 100;

    if (empty($title) || empty($date) || empty($venue)) {
        echo json_encode(['success' => false, 'message' => 'Title, Date, and Venue are required']);
        exit;
    }

    // Handle File Upload
    $image_url = null;
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = uniqid() . '_' . basename($_FILES['poster']['name']);
        $uploadFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['poster']['tmp_name'], $uploadFile)) {
            $image_url = 'uploads/' . $fileName;
        }
    }

    try {
        $sql = "INSERT INTO events (title, date, venue, description, price, total_tickets, organizer_id, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $date, $venue, $description, $price, $total_tickets, $user_id, $image_url]);

        echo json_encode(['success' => true, 'message' => 'Event created successfully']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
