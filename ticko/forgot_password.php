<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'] ?? '';

if (empty($email)) {
    echo json_encode(['status' => 'error', 'message' => 'Email is required']);
    exit;
}

try {
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id, name FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        // Don't reveal if email exists or not for security
        echo json_encode(['status' => 'success', 'message' => 'If your email is registered, you will receive a password reset link shortly.']);
        exit;
    }

    // Generate secure reset token
    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // Store token in database (you'll need to create this table)
    // For now, we'll just return success since the table might not exist
    // In production, you would:
    // 1. Create a password_resets table
    // 2. Insert the token with expiration
    // 3. Send email with reset link

    /*
    CREATE TABLE IF NOT EXISTS password_resets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        token VARCHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    );
    */

    // Uncomment when table is created:
    /*
    $stmt = $pdo->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], $token, $expires]);
    */

    // In production, send email here
    // For testing, you can log the token or return it
    // mail($email, "Password Reset", "Click here to reset: reset-password.html?token=$token");

    echo json_encode([
        'status' => 'success',
        'message' => 'If your email is registered, you will receive a password reset link shortly.',
        // Remove this in production - only for testing:
        'debug_token' => $token
    ]);

} catch (PDOException $e) {
    error_log("Forgot password error: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'An error occurred. Please try again later.']);
}
?>
