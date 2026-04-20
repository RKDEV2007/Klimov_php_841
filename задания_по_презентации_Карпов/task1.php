<?php
// Задание 1:
// Создайте файл 1-1.php, содержащий 5 разных переменных, присвойте значения разного типа,
// и с помощью gettype() выведите тип каждой переменной.

$varInt = 42;
$varFloat = 3.14;
$varString = "PHP";
$varBool = true;
$varArray = [1, 2, 3];

echo "varInt: " . gettype($varInt) . "<br>";
echo "varFloat: " . gettype($varFloat) . "<br>";
echo "varString: " . gettype($varString) . "<br>";
echo "varBool: " . gettype($varBool) . "<br>";
echo "varArray: " . gettype($varArray) . "<br>";
