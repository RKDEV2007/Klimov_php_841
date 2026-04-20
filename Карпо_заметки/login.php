<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/auth.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$user = findUserByEmail($pdo, $email);
if (!$user || !password_verify($password, $user['password_hash'])) {
    jsonResponse(['ok' => false, 'error' => 'invalid credentials'], 401);
}

$_SESSION['user_id'] = (int)$user['id'];
jsonResponse(['ok' => true, 'user_id' => (int)$user['id']]);
