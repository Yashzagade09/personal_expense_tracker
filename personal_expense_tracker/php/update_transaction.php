<?php
/**
 * UPDATE TRANSACTION
 * Modify an existing transaction
 */
require_once 'config/database.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Require authentication
requireLogin();

// Accept both PUT and POST requests
if (!in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'POST'])) {
    sendJSON(['success' => false, 'message' => 'Invalid request method'], 405);
}

$user_id = getUserId();


// Parse PUT data if needed
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    parse_str(file_get_contents('php://input'), $_PUT);
    $data = $_PUT;
} else {
    $data = $_POST;
}

// Get data
$transaction_id = intval($data['transaction_id'] ?? $_GET['id'] ?? 0);
$transaction_type = $data['transaction_type'] ?? 'expense';
$amount = floatval($data['amount'] ?? 0);
$category_id = intval($data['category_id'] ?? 0);
$description = trim($data['description'] ?? '');
$transaction_date = $data['transaction_date'] ?? date('Y-m-d');
$payment_method = $data['payment_method'] ?? 'cash';

// Validation
$errors = [];

if ($transaction_id <= 0) {
    $errors[] = 'Invalid transaction ID';
}

if ($amount <= 0) {
    $errors[] = 'Amount must be greater than 0';
}

if (!in_array($transaction_type, ['income', 'expense'])) {
    $errors[] = 'Transaction type must be either income or expense';
}

if (!validateDate($transaction_date)) {
    $errors[] = 'Invalid date format';
}

if (!empty($errors)) {
    sendJSON(['success' => false, 'message' => implode(', ', $errors)], 400);
}

try {
    // First, verify transaction exists and belongs to user
    $checkStmt = $pdo->prepare("
        SELECT transaction_id 
        FROM transactions 
        WHERE transaction_id = ? AND user_id = ?
    ");
    $checkStmt->execute([$transaction_id, $user_id]);
    
    if (!$checkStmt->fetch()) {
        sendJSON(['success' => false, 'message' => 'Transaction not found or access denied'], 404);
    }
    
    // Update transaction
    $stmt = $pdo->prepare("
        UPDATE transactions
        SET 
            transaction_type = ?,
            amount = ?,
            category_id = ?,
            description = ?,
            transaction_date = ?,
            payment_method = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE transaction_id = ? AND user_id = ?
        RETURNING transaction_id, amount, transaction_type, transaction_date
    ");
    
    $stmt->execute([
        $transaction_type,
        $amount,
        $category_id > 0 ? $category_id : null,
        $description,
        $transaction_date,
        $payment_method,
        $transaction_id,
        $user_id
    ]);
    
    $result = $stmt->fetch();
    
    if ($result) {
        sendJSON([
            'success' => true,
            'message' => 'Transaction updated successfully',
            'data' => [
                'transaction_id' => $result['transaction_id'],
                'amount' => $result['amount'],
                'type' => $result['transaction_type'],
                'date' => $result['transaction_date']
            ]
        ]);
    } else {
        sendJSON(['success' => false, 'message' => 'Failed to update transaction'], 500);
    }

} catch (PDOException $e) {
    error_log('Update Transaction Error: ' . $e->getMessage());
    sendJSON(['success' => false, 'message' => 'Failed to update transaction'], 500);
}
?>