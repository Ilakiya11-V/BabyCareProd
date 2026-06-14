<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: user-login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$next = trim($_POST['next'] ?? 'index.html');

if (!preg_match('/^[A-Za-z0-9._\/?-]+$/', $next)) {
    $next = 'index.html';
}

if ($username === 'user' && $password === 'user123') {
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_name'] = $username;
    header('Location: ' . $next);
    exit;
}

$_SESSION['user_auth_error'] = 'Invalid username or password.';
header('Location: user-login.php?next=' . urlencode($next));
exit;
