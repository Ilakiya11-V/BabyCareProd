<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

$validUser = 'admin';
$validPassword = 'admin123';

if ($username === $validUser && $password === $validPassword) {
    $_SESSION['admin_logged_in'] = true;
    header('Location: admin-dashboard.php');
    exit;
}

$_SESSION['auth_error'] = 'Invalid username or password.';
header('Location: login.php');
exit;
