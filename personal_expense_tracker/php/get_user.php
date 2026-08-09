<?php
// ==========================================
// GET USER INFO
// ==========================================


require_once 'config/database.php';
require_once 'includes/functions.php';
header('Content-Type: application/json');

// Require authentication
requireLogin();

$user_id = getUserId();

try {
    $stmt = $pdo->prepare("
        SELECT user_id, username, email, full_name, created_at
        FROM users
        WHERE user_id = ?
    ");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if ($user) {
        // Remove sensitive data
        unset($user['password_hash']);
        
        sendJSON([
            'success' => true,
            'user' => $user
        ]);
    } else {
        sendJSON(['success' => false, 'message' => 'User not found'], 404);
    }

} catch (PDOException $e) {
    sendJSON(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
}
?>