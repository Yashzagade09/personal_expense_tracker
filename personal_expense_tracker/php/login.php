<?php
// ==========================================
// USER LOGIN HANDLER
// Location: php/login.php
// ==========================================

session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: ../dashboard.html');
    exit();
}

define('DB_HOST', '/var/run/postgresql');
define('DB_NAME', 'expense_tracker');
define('DB_USER', 'expense_user');
define('DB_PASS', 'PostgresStrong123'); // Change to your actual password

try {
    $pdo = new PDO(
        "pgsql:host=" . DB_HOST . ";dbname=" . DB_NAME,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        ]
    );
} catch (PDOException $e) {
    header('Location: ../login.html?error=Database+connection+failed.+Please+try+again.');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        header('Location: ../login.html?error=Please+fill+in+all+fields');
        exit();
    }

    try {
        $stmt = $pdo->prepare("
            SELECT user_id, username, email, password_hash, full_name
            FROM users WHERE username = ? OR email = ?
        ");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            header('Location: ../login.html?error=Invalid+username+or+password');
            exit();
        }

        $_SESSION['user_id']   = $user['user_id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['email']     = $user['email'];
        $_SESSION['full_name'] = $user['full_name'];

        header('Location: ../dashboard.html');
        exit();

    } catch (PDOException $e) {
        header('Location: ../login.html?error=A+server+error+occurred.+Please+try+again.');
        exit();
    }
} else {
    header('Location: ../login.html');
    exit();
}
?>