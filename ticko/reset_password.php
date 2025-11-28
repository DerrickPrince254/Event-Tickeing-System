<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$token = $input['token'] ?? '';
$password = $input['password'] ?? '';

if (empty($token) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Token and password are required']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['status' => 'error', 'message' => 'Password must be at least 6 characters']);
    exit;
}

try {
    // Verify token and get user_id
    // Note: This requires the password_resets table to exist
    // For now, we'll return an error message since the table might not exist

    /*
    $stmt = $pdo->prepare("
        SELECT user_id FROM password_resets 
        WHERE token = ? AND expires_at > NOW()
        ORDER BY created_at DESC LIMIT 1
    ");
    $stmt->execute([$token]);
    $reset = $stmt->fetch();

    if (!$reset) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid or expired reset token']);
        exit;
    }

    // Hash the new password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Update user's password
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$hashedPassword, $reset['user_id']]);

    // Delete used token
    $stmt = $pdo->prepare("DELETE FROM password_resets WHERE token = ?");
    $stmt->execute([$token]);

    echo json_encode(['status' => 'success', 'message' => 'Password updated successfully']);
    */

    // Temporary response until password_resets table is created
    echo json_encode([
        'status' => 'error',
        'message' => 'Password reset functionality requires database setup. Please create the password_resets table first.'
    ]);

} catch (PDOException $e) {
    error_log("Reset password error: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'An error occurred. Please try again later.']);
}
?>
