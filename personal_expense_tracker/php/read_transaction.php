<?php
/**
 * READ SINGLE TRANSACTION
 * Get details of a specific transaction by ID
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Require authentication
requireLogin();

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJSON(['success' => false, 'message' => 'Invalid request method'], 405);
}

$user_id = getUserId();
$transaction_id = intval($_GET['id'] ?? 0);

// Validation
if ($transaction_id <= 0) {
    sendJSON(['success' => false, 'message' => 'Invalid transaction ID'], 400);
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            t.transaction_id,
            t.amount,
            t.transaction_type,
            t.description,
            t.transaction_date,
            t.payment_method,
            t.created_at,
            t.updated_at,
            c.category_id,
            c.category_name,
            c.category_type
        FROM transactions t
        LEFT JOIN categories c ON t.category_id = c.category_id
        WHERE t.transaction_id = ? AND t.user_id = ?
    ");
    
    $stmt->execute([$transaction_id, $user_id]);
    $transaction = $stmt->fetch();
    
    if (!$transaction) {
        sendJSON(['success' => false, 'message' => 'Transaction not found'], 404);
    }
    
    sendJSON([
        'success' => true,
        'data' => [
            'transaction' => $transaction
        ]
    ]);

} catch (PDOException $e) {
    error_log('Read Transaction Error: ' . $e->getMessage());
    sendJSON(['success' => false, 'message' => 'Failed to fetch transaction'], 500);
}
?>