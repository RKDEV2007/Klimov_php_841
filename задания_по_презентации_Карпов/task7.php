<?php
// Задание 7:
// Создайте массив с элементами Name, Address, Phone, Mail и заполните его.
// С помощью foreach выведите: «элемент: значение».

$profile = [
    'Name' => 'Ivan Ivanov',
    'Address' => 'Moscow, Lenina 10',
    'Phone' => '+7-900-123-45-67',
    'Mail' => 'ivan@example.com',
];

foreach ($profile as $key => $value) {
    echo "$key: $value<br>";
}
