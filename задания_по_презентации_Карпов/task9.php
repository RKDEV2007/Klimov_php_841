<?php
// Задание 9:
// С помощью cookie реализуйте запоминание количества посещений страницы пользователем.

$visits = isset($_COOKIE['visits']) ? (int)$_COOKIE['visits'] : 0;
$visits++;

setcookie('visits', (string)$visits, time() + 3600 * 24 * 30);

echo "Количество посещений: $visits";
