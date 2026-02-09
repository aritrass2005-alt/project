<?php
session_start();

$admin_email = 'admin@123.com';
$admin_password = 'admin123';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === $admin_email && $password === $admin_password) {
    $_SESSION['user_role'] = 'Admin';
    $_SESSION['user_email'] = $email;
    unset($_SESSION['login_error']);
    header('Location: dashboard.php');
    exit;
}

$_SESSION['login_error'] = 'Invalid credentials. Please use the admin email and password.';
header('Location: index.php#login');
exit;
