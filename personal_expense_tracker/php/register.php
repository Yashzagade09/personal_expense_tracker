<?php
// ==========================================
// USER REGISTRATION HANDLER
// Location: php/register.php
// ==========================================

session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: ../dashboard.html');
    exit();
}

// Include database connection
require_once 'config/database.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.html');
    exit();
}

// Get form data
$fullname         = trim($_POST['fullname'] ?? '');
$username         = trim($_POST['username'] ?? '');
$email            = trim($_POST['email'] ?? '');
$password         = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// ===============================
// Validation
// ===============================
$errors = [];

if (empty($fullname)) {
    $errors[] = 'Full name is required';
}

if (empty($username) || strlen($username) < 3) {
    $errors[] = 'Username must be at least 3 characters';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid email is required';
}

if (empty($password) || strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters';
}

if ($password !== $confirm_password) {
    $errors[] = 'Passwords do not match';
}

// If validation fails
if (!empty($errors)) {
    header('Location: ../register.html?error=' . urlencode(implode(', ', $errors)));
    exit();
}

try {
    // ===============================
    // Check if username exists
    // ===============================
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->execute([$username]);

    if ($stmt->fetch()) {
        header('Location: ../register.html?error=Username+already+taken');
        exit();
    }

    // ===============================
    // Check if email exists
    // ===============================
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        header('Location: ../register.html?error=Email+already+registered');
        exit();
    }

    // ===============================
    // Insert user
    // ===============================
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password_hash, full_name, created_at, updated_at)
        VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
        RETURNING user_id
    ");

    $stmt->execute([$username, $email, $password_hash, $fullname]);

    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id']   = $user['user_id'];
        $_SESSION['username']  = $username;
        $_SESSION['email']     = $email;
        $_SESSION['full_name'] = $fullname;

        header('Location: ../dashboard.html');
        exit();
    } else {
        header('Location: ../register.html?error=Account+creation+failed');
        exit();
    }

} catch (PDOException $e) {
    // For debugging (optional):
    // echo $e->getMessage(); exit();

    header('Location: ../register.html?error=Server+error.+Please+try+again');
    exit();
}
?>