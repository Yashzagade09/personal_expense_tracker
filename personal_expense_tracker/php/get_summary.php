<?php
/**
 * GET SUMMARY STATISTICS
 * Get total income, expenses, balance, and budget info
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

// Get query parameters (default to current month)
$month = intval($_GET['month'] ?? date('n'));
$year = intval($_GET['year'] ?? date('Y'));

// Validation
if ($month < 1 || $month > 12) {
    sendJSON(['success' => false, 'message' => 'Invalid month'], 400);
}

if ($year < 2000 || $year > 2100) {
    sendJSON(['success' => false, 'message' => 'Invalid year'], 400);
}

try {
    // Get income, expense, and balance for the month
    $stmt = $pdo->prepare("
        SELECT 
            COALESCE(SUM(CASE WHEN transaction_type = 'income' THEN amount ELSE 0 END), 0) as total_income,
            COALESCE(SUM(CASE WHEN transaction_type = 'expense' THEN amount ELSE 0 END), 0) as total_expense,
            COALESCE(SUM(CASE WHEN transaction_type = 'income' THEN amount ELSE -amount END), 0) as balance,
            COUNT(CASE WHEN transaction_type = 'income' THEN 1 END) as income_count,
            COUNT(CASE WHEN transaction_type = 'expense' THEN 1 END) as expense_count
        FROM transactions
        WHERE user_id = ? 
            AND EXTRACT(MONTH FROM transaction_date) = ?
            AND EXTRACT(YEAR FROM transaction_date) = ?
    ");
    $stmt->execute([$user_id, $month, $year]);
    $summary = $stmt->fetch();
    
    // Get budget information
    $budgetStmt = $pdo->prepare("
        SELECT budget_amount, alert_threshold, alert_enabled
        FROM budgets
        WHERE user_id = ? AND month = ? AND year = ?
    ");
    $budgetStmt->execute([$user_id, $month, $year]);
    $budget = $budgetStmt->fetch();
    
    $budget_amount = $budget ? floatval($budget['budget_amount']) : 0;
    $total_expense = floatval($summary['total_expense']);
    $budget_left = $budget_amount - $total_expense;
    $budget_percentage = $budget_amount > 0 ? round(($total_expense / $budget_amount) * 100, 2) : 0;
    
    // Check if budget alert should be triggered
    $alert_threshold = $budget ? intval($budget['alert_threshold']) : 80;
    $alert_enabled = $budget ? (bool)$budget['alert_enabled'] : false;
    $alert_triggered = $alert_enabled && $budget_percentage >= $alert_threshold;
    
    // Get category-wise breakdown
    $categoryStmt = $pdo->prepare("
        SELECT 
            c.category_name,
            c.category_type,
            COALESCE(SUM(t.amount), 0) as total,
            COUNT(t.transaction_id) as count
        FROM categories c
        LEFT JOIN transactions t ON c.category_id = t.category_id 
            AND t.user_id = ?
            AND EXTRACT(MONTH FROM t.transaction_date) = ?
            AND EXTRACT(YEAR FROM t.transaction_date) = ?
        WHERE (c.user_id = ? OR c.user_id IS NULL)
            AND c.category_type = 'expense'
        GROUP BY c.category_id, c.category_name, c.category_type
        HAVING SUM(t.amount) > 0
        ORDER BY total DESC
        LIMIT 5
    ");
    $categoryStmt->execute([$user_id, $month, $year, $user_id]);
    $top_categories = $categoryStmt->fetchAll();
    
    sendJSON([
        'success' => true,
        'data' => [
            'summary' => [
                'total_income' => floatval($summary['total_income']),
                'total_expense' => $total_expense,
                'balance' => floatval($summary['balance']),
                'income_count' => intval($summary['income_count']),
                'expense_count' => intval($summary['expense_count'])
            ],
            'budget' => [
                'amount' => $budget_amount,
                'spent' => $total_expense,
                'remaining' => $budget_left,
                'percentage_used' => $budget_percentage,
                'alert_threshold' => $alert_threshold,
                'alert_triggered' => $alert_triggered
            ],
            'top_categories' => $top_categories,
            'period' => [
                'month' => $month,
                'year' => $year,
                'month_name' => date('F', mktime(0, 0, 0, $month, 1))
            ]
        ]
    ]);

} catch (PDOException $e) {
    error_log('Get Summary Error: ' . $e->getMessage());
    sendJSON(['success' => false, 'message' => 'Failed to fetch summary'], 500);
}
?>