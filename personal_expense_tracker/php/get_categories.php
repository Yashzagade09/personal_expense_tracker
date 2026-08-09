<?php
/**
 * GET CATEGORIES
 * Retrieve all available categories for the user
 */
require_once 'config/database.php';
require_once 'includes/functions.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);


header('Content-Type: application/json');

// Require authentication
requireLogin();

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJSON(['success' => false, 'message' => 'Invalid request method'], 405);
}

$user_id = getUserId();

// Get query parameters
$type = $_GET['type'] ?? null; // 'income' or 'expense'
$include_counts = isset($_GET['include_counts']) && $_GET['include_counts'] === 'true';

try {
    if ($include_counts) {
        // Get categories with transaction counts
        $sql = "
            SELECT 
                c.category_id,
                c.category_name,
                c.category_type,
                c.is_default,
                COUNT(t.transaction_id) as transaction_count,
                COALESCE(SUM(t.amount), 0) as total_amount
            FROM categories c
            LEFT JOIN transactions t ON c.category_id = t.category_id AND t.user_id = ?
            WHERE (c.user_id = ? OR c.user_id IS NULL)
        ";
        
        $params = [$user_id, $user_id];
        
        if ($type && in_array($type, ['income', 'expense'])) {
            $sql .= " AND c.category_type = ?";
            $params[] = $type;
        }
        
        $sql .= " GROUP BY c.category_id, c.category_name, c.category_type, c.is_default";
        $sql .= " ORDER BY c.category_type, c.category_name ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
    } else {
        // Get categories without counts (faster)
        $sql = "
            SELECT 
                category_id,
                category_name,
                category_type,
                is_default
            FROM categories
            WHERE (user_id = ? OR user_id IS NULL)
        ";
        
        $params = [$user_id];
        
        if ($type && in_array($type, ['income', 'expense'])) {
            $sql .= " AND category_type = ?";
            $params[] = $type;
        }
        
        $sql .= " ORDER BY category_type, category_name ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    }
    
    $categories = $stmt->fetchAll();
    
    // Group by type
    $grouped = [
        'income' => [],
        'expense' => []
    ];
    
    foreach ($categories as $category) {
        $grouped[$category['category_type']][] = $category;
    }
    
    sendJSON([
        'success' => true,
        'data' => [
            'categories' => $categories,
            'grouped' => $grouped,
            'total_count' => count($categories)
        ]
    ]);

} catch (PDOException $e) {
    error_log('Get Categories Error: ' . $e->getMessage());
    sendJSON(['success' => false, 'message' => 'Failed to fetch categories'], 500);
}
?>