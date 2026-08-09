<?php
/**
 * BUDGET MANAGER
 * GET current budget or SET a new one
 */
require_once 'config/database.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');
requireLogin();

$user_id = getUserId();
$month = intval($_GET['month'] ?? date('n'));
$year  = intval($_GET['year']  ?? date('Y'));

// ── GET ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $pdo->prepare("
            SELECT budget_id, budget_amount, month, year, alert_threshold, alert_enabled
            FROM budgets
            WHERE user_id = ? AND month = ? AND year = ?
        ");
        $stmt->execute([$user_id, $month, $year]);
        $budget = $stmt->fetch();

        // Also get current spending for this month
        $spendStmt = $pdo->prepare("
            SELECT COALESCE(SUM(amount), 0) as spent
            FROM transactions
            WHERE user_id = ?
              AND transaction_type = 'expense'
              AND EXTRACT(MONTH FROM transaction_date) = ?
              AND EXTRACT(YEAR  FROM transaction_date) = ?
        ");
        $spendStmt->execute([$user_id, $month, $year]);
        $spending = $spendStmt->fetch();

        $spent  = floatval($spending['spent']);
        $amount = $budget ? floatval($budget['budget_amount']) : 0;
        $remaining  = $amount - $spent;
        $percentage = $amount > 0 ? round(($spent / $amount) * 100, 1) : 0;

        sendJSON([
            'success' => true,
            'data' => [
                'budget'     => $budget ?: null,
                'spent'      => $spent,
                'remaining'  => $remaining,
                'percentage' => $percentage,
                'month'      => $month,
                'year'       => $year,
                'month_name' => date('F', mktime(0, 0, 0, $month, 1))
            ]
        ]);
    } catch (PDOException $e) {
        sendJSON(['success' => false, 'message' => 'Failed to fetch budget: ' . $e->getMessage()], 500);
    }
}

// ── POST (save / update) ─────────────────────────────
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $budget_amount   = floatval($_POST['budget_amount'] ?? 0);
    $alert_threshold = intval($_POST['alert_threshold'] ?? 80);
    $alert_enabled   = isset($_POST['alert_enabled']) ? 1 : 0;
    $month           = intval($_POST['month'] ?? date('n'));
    $year            = intval($_POST['year']  ?? date('Y'));

    if ($budget_amount <= 0) {
        sendJSON(['success' => false, 'message' => 'Budget amount must be greater than 0'], 400);
    }

    if ($alert_threshold < 1 || $alert_threshold > 100) {
        sendJSON(['success' => false, 'message' => 'Alert threshold must be between 1 and 100'], 400);
    }

    try {
        // Upsert — update if exists, insert if not
        $stmt = $pdo->prepare("
            INSERT INTO budgets (user_id, budget_amount, month, year, alert_threshold, alert_enabled, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
            ON CONFLICT (user_id, month, year)
            DO UPDATE SET
                budget_amount   = EXCLUDED.budget_amount,
                alert_threshold = EXCLUDED.alert_threshold,
                alert_enabled   = EXCLUDED.alert_enabled,
                updated_at      = NOW()
        ");
        $stmt->execute([$user_id, $budget_amount, $month, $year, $alert_threshold, $alert_enabled]);

        sendJSON([
            'success' => true,
            'message' => 'Budget saved successfully!',
            'data'    => [
                'budget_amount'   => $budget_amount,
                'month'           => $month,
                'year'            => $year,
                'alert_threshold' => $alert_threshold,
                'alert_enabled'   => (bool)$alert_enabled
            ]
        ]);
    } catch (PDOException $e) {
        sendJSON(['success' => false, 'message' => 'Failed to save budget: ' . $e->getMessage()], 500);
    }
}

// ── DELETE ───────────────────────────────────────────
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str(file_get_contents('php://input'), $input);
    $month = intval($input['month'] ?? date('n'));
    $year  = intval($input['year']  ?? date('Y'));

    try {
        $stmt = $pdo->prepare("DELETE FROM budgets WHERE user_id = ? AND month = ? AND year = ?");
        $stmt->execute([$user_id, $month, $year]);
        sendJSON(['success' => true, 'message' => 'Budget removed successfully']);
    } catch (PDOException $e) {
        sendJSON(['success' => false, 'message' => 'Failed to remove budget'], 500);
    }
}

else {
    sendJSON(['success' => false, 'message' => 'Invalid request method'], 405);
}
?>