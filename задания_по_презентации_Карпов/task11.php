<?php
// Задание 11:
// Создайте сценарий базовой аутентификации.
// Сценарий должен проверять учетные данные и принимать решение о допуске / недопуске.

$validUser = 'admin';
$validPass = 'megapass';

$user = $_SERVER['PHP_AUTH_USER'] ?? null;
$pass = $_SERVER['PHP_AUTH_PW'] ?? null;

if ($user !== $validUser || $pass !== $validPass) {
    header('WWW-Authenticate: Basic realm="Protected Area"');
    header('HTTP/1.0 401 Unauthorized');
    echo 'Доступ запрещен';
    exit;
}

echo "Добро пожаловать, $user!";
