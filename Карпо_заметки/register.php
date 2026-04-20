<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/auth.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    jsonResponse(['ok' => false, 'error' => 'fill all fields'], 400);
}

if (findUserByEmail($pdo, $email)) {
    jsonResponse(['ok' => false, 'error' => 'email already exists'], 409);
}

$userId = registerUser($pdo, $name, $email, $password);
$_SESSION['user_id'] = $userId;
jsonResponse(['ok' => true, 'user_id' => $userId]);
