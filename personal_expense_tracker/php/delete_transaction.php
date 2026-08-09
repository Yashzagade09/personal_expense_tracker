<?php
/**
 * DELETE TRANSACTION
 * Remove a transaction permanently
 */
require_once 'config/database.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Require authentication
requireLogin();

// Accept both DELETE and POST requests
if (!in_array($_SERVER['REQUEST_METHOD'], ['DELETE', 'POST'])) {
    sendJSON(['success' => false, 'message' => 'Invalid request method'], 405);
}

$user_id = getUserId();

// Get transaction ID from URL parameter or POST data
$transaction_id = intval($_GET['id'] ?? $_POST['transaction_id'] ?? 0);

// Validation
if ($transaction_id <= 0) {
    sendJSON(['success' => false, 'message' => 'Invalid transaction ID'], 400);
}

try {
    // First, verify transaction exists and get details before deletion
    $checkStmt = $pdo->prepare("
        SELECT transaction_id, amount, transaction_type, description
        FROM transactions 
        WHERE transaction_id = ? AND user_id = ?
    ");
    $checkStmt->execute([$transaction_id, $user_id]);
    $transaction = $checkStmt->fetch();
    
    if (!$transaction) {
        sendJSON(['success' => false, 'message' => 'Transaction not found or access denied'], 404);
    }
    
    // Delete transaction
    $stmt = $pdo->prepare("
        DELETE FROM transactions
        WHERE transaction_id = ? AND user_id = ?
    ");
    
    $stmt->execute([$transaction_id, $user_id]);
    
    if ($stmt->rowCount() > 0) {
        sendJSON([
            'success' => true,
            'message' => 'Transaction deleted successfully',
            'data' => [
                'deleted_id' => $transaction['transaction_id'],
                'amount' => $transaction['amount'],
                'type' => $transaction['transaction_type']
            ]
        ]);
    } else {
        sendJSON(['success' => false, 'message' => 'Failed to delete transaction'], 500);
    }

} catch (PDOException $e) {
    error_log('Delete Transaction Error: ' . $e->getMessage());
    sendJSON(['success' => false, 'message' => 'Failed to delete transaction'], 500);
}
?>