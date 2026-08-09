<?php
/**
 * CREATE TRANSACTION
 */

session_start(); // VERY IMPORTANT

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json');

// Check login manually (safer)
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'User not authenticated'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get form data
$transaction_type = $_POST['transaction_type'] ?? 'expense';
$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
$category_id = isset($_POST['category']) ? intval($_POST['category']) : 0;
$description = trim($_POST['description'] ?? '');
$transaction_date = $_POST['transaction_date'] ?? date('Y-m-d');
$payment_method = $_POST['payment_method'] ?? 'cash';

// Validation
if ($amount <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Amount must be greater than 0'
    ]);
    exit;
}

if (!in_array($transaction_type, ['income', 'expense'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid transaction type'
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO transactions
        (user_id, category_id, amount, transaction_type, description, transaction_date, payment_method, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
        $user_id,
        $category_id,
        $amount,
        $transaction_type,
        $description,
        $transaction_date,
        $payment_method
    ]);

    $transaction_id = $pdo->lastInsertId();

    echo json_encode([
        'success' => true,
        'message' => ucfirst($transaction_type) . ' added successfully',
        'transaction_id' => $transaction_id
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}