<?php
/**
 * READ TRANSACTIONS (LIST)
 * Get all transactions with filtering and pagination
 */
error_log('SESSION user_id: ' . print_r($_SESSION['user_id'] ?? 'NOT SET', true));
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

// Get query parameters
$limit = intval($_GET['limit'] ?? 50);
$offset = intval($_GET['offset'] ?? 0);
$type = $_GET['type'] ?? null; // 'income' or 'expense'
$category_id = intval($_GET['category_id'] ?? 0);
$month = intval($_GET['month'] ?? 0);
$year = intval($_GET['year'] ?? 0);
$start_date = $_GET['start_date'] ?? null;
$end_date = $_GET['end_date'] ?? null;
$search = trim($_GET['search'] ?? '');

// Limit validation
if ($limit > 100) $limit = 100;
if ($limit < 1) $limit = 10;

try {
    // Build query
    $sql = "
        SELECT 
            t.transaction_id,
            t.amount,
            t.transaction_type,
            t.description,
            t.transaction_date,
            t.payment_method,
            t.created_at,
            c.category_id,
            c.category_name,
            c.category_type
        FROM transactions t
        LEFT JOIN categories c ON t.category_id = c.category_id
        WHERE t.user_id = ?
    ";
    
    $params = [$user_id];
    
    // Filter by type
    if ($type && in_array($type, ['income', 'expense'])) {
        $sql .= " AND t.transaction_type = ?";
        $params[] = $type;
    }
    
    // Filter by category
    if ($category_id > 0) {
        $sql .= " AND t.category_id = ?";
        $params[] = $category_id;
    }
    
    // Filter by month and year
    if ($month > 0 && $year > 0) {
        $sql .= " AND EXTRACT(MONTH FROM t.transaction_date) = ? AND EXTRACT(YEAR FROM t.transaction_date) = ?";
        $params[] = $month;
        $params[] = $year;
    }
    
    // Filter by date range
    if ($start_date && validateDate($start_date)) {
        $sql .= " AND t.transaction_date >= ?";
        $params[] = $start_date;
    }
    
    if ($end_date && validateDate($end_date)) {
        $sql .= " AND t.transaction_date <= ?";
        $params[] = $end_date;
    }
    
    // Search in description
    if (!empty($search)) {
        $sql .= " AND t.description ILIKE ?";
        $params[] = '%' . $search . '%';
    }
    
    // Order by date (newest first)
    $sql .= " ORDER BY t.transaction_date DESC, t.created_at DESC";
    
    // Pagination
    $sql .= " LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $transactions = $stmt->fetchAll();
    
    // Get total count for pagination
    $countSql = "SELECT COUNT(*) as total FROM transactions WHERE user_id = ?";
    $countParams = [$user_id];
    
    if ($type && in_array($type, ['income', 'expense'])) {
        $countSql .= " AND transaction_type = ?";
        $countParams[] = $type;
    }
    
    if ($category_id > 0) {
        $countSql .= " AND category_id = ?";
        $countParams[] = $category_id;
    }
    
    if ($month > 0 && $year > 0) {
        $countSql .= " AND EXTRACT(MONTH FROM transaction_date) = ? AND EXTRACT(YEAR FROM transaction_date) = ?";
        $countParams[] = $month;
        $countParams[] = $year;
    }
    
    if ($start_date && validateDate($start_date)) {
        $countSql .= " AND transaction_date >= ?";
        $countParams[] = $start_date;
    }
    
    if ($end_date && validateDate($end_date)) {
        $countSql .= " AND transaction_date <= ?";
        $countParams[] = $end_date;
    }
    
    if (!empty($search)) {
        $countSql .= " AND description ILIKE ?";
        $countParams[] = '%' . $search . '%';
    }
    
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($countParams);
    $total = $countStmt->fetch()['total'];
    
    sendJSON([
        'success' => true,
        'data' => [
            'transactions' => $transactions,
            'pagination' => [
                'total' => $total,
                'limit' => $limit,
                'offset' => $offset,
                'current_page' => floor($offset / $limit) + 1,
                'total_pages' => ceil($total / $limit)
            ]
        ]
    ]);

} catch (PDOException $e) {
    error_log('Read Transactions Error: ' . $e->getMessage());
    sendJSON(['success' => false, 'message' => 'Failed to fetch transactions'], 500);
}
?>