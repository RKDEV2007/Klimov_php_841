<?php
// Задание 8:
// Создайте форму с полями num1, num2, operator.
// Напишите скрипт калькулятора, который принимает значения, вычисляет результат и выводит его.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = isset($_POST['num1']) ? (float)$_POST['num1'] : 0;
    $num2 = isset($_POST['num2']) ? (float)$_POST['num2'] : 0;
    $operator = $_POST['operator'] ?? '+';

    $result = null;
    $error = '';

    switch ($operator) {
        case '+': $result = $num1 + $num2; break;
        case '-': $result = $num1 - $num2; break;
        case '*': $result = $num1 * $num2; break;
        case '/':
            if ($num2 == 0.0) {
                $error = 'Деление на ноль запрещено';
            } else {
                $result = $num1 / $num2;
            }
            break;
        default:
            $error = 'Неизвестный оператор';
    }
}
?>
<!doctype html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Калькулятор</title></head>
<body>
<form method="post">
    num1: <input type="number" step="any" name="num1" required><br>
    num2: <input type="number" step="any" name="num2" required><br>
    operator:
    <select name="operator">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
    </select><br>
    <button type="submit">Вычислить</button>
</form>
<?php if (!empty($error)): ?>
    <p>Ошибка: <?= htmlspecialchars($error) ?></p>
<?php elseif (isset($result)): ?>
    <p>Результат: <?= $result ?></p>
<?php endif; ?>
</body>
</html>
