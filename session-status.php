<?php
session_start();
header('Content-Type: application/json');
echo json_encode([
    'userLoggedIn' => !empty($_SESSION['user_logged_in']),
    'adminLoggedIn' => !empty($_SESSION['admin_logged_in']),
]);
