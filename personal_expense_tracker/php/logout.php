<?php
// ==========================================
// USER LOGOUT
// ==========================================

session_start();
$_SESSION = [];

if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

session_destroy();

header('Location: /personal_expense_tracker/login.html');
exit();
?>