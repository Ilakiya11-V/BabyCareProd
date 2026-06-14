<?php
session_start();
unset($_SESSION['user_logged_in'], $_SESSION['user_name']);
header('Location: user-login.php');
exit;
