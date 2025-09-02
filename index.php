<?php
// Функции для заданий

// Задание 1
function sumOfDigits($number) 
{
    $sum = 0;
    $number = abs((int)$number); 
    while ($number > 0) {
        $sum += $number % 10;
        $number = (int)($number / 10);
    }
    return $sum;
}

// Задание 2
function greetUser($name) 
{
    if (!empty($name)) 
        return "<p>Приветствую, <strong>" . htmlspecialchars($name) . "</strong>! Рад вас видеть!</p>";
    
    return "";
}

// Задание 3
function divideUntilLessThanTen($number) 
{
    $iterations = 0;
    $current = abs($number);
    
    while ($current >= 10) 
    {
        $current = $current / 2;
        $iterations++;
    }
    
    return $iterations;
}

// Задание 4
function sumOfThreeNumbers($num1, $num2, $num3) 
{
    return (float)$num1 + (float)$num2 + (float)$num3;
}

// Задание 5
function getBirthdayWeekday($year, $month, $day) 
{

    if (checkdate($month, $day, $year)) {
        $timestamp = mktime(0, 0, 0, $month, $day, $year);
        $weekday = date('l', $timestamp);
        
        $russianDays = [
            'Monday' => 'Понедельник',
            'Tuesday' => 'Вторник',
            'Wednesday' => 'Среда',
            'Thursday' => 'Четверг',
            'Friday' => 'Пятница',
            'Saturday' => 'Суббота',
            'Sunday' => 'Воскресенье'
        ];
        
        return $russianDays[$weekday] ?? $weekday;
    }
    return "Неверная дата!";
}

// Задание 6
function displayFullName($lastName, $firstName, $middleName) {
    $result = "";
    if (!empty($lastName)) $result .= "Фамилия: " . htmlspecialchars($lastName) . "<br>";
    if (!empty($firstName)) $result .= "Имя: " . htmlspecialchars($firstName) . "<br>";
    if (!empty($middleName)) $result .= "Отчество: " . htmlspecialchars($middleName) . "<br>";
    return $result;
}

// Обработка форм
$result1 = $result2 = $result3 = $result4 = $result5 = $result6 = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    // Задание 1
    if (isset($_POST['task1_number'])) {
        $number = $_POST['task1_number'];
        $result1 = "<p>Сумма цифр числа $number: " . sumOfDigits($number) . "</p>";
    }
    
    // Задание 2
    if (isset($_POST['task2_name'])) 
    {
        $result2 = greetUser($_POST['task2_name']);
    }
    
    // Задание 3
    if (isset($_POST['task3_number'])) 
    {
        $number = $_POST['task3_number'];
        $iterations = divideUntilLessThanTen($number);
        $result3 = "<p>Для числа $number потребовалось $iterations итераций деления на 2</p>";
    }
    
    // Задание 4
    if (isset($_POST['task4_num1']) && isset($_POST['task4_num2']) && isset($_POST['task4_num3'])) 
    {
        $sum = sumOfThreeNumbers($_POST['task4_num1'], $_POST['task4_num2'], $_POST['task4_num3']);
        $result4 = "<p>Сумма чисел: $sum</p>";
    }
    
    // Задание 5
    if (isset($_POST['birth_year']) && isset($_POST['birth_month']) && isset($_POST['birth_day'])) 
    {
        $weekday = getBirthdayWeekday($_POST['birth_year'], $_POST['birth_month'], $_POST['birth_day']);
        $result5 = "<p>Вы родились в: $weekday</p>";
    }
    
    // Задание 6
    if (isset($_POST['last_name']) && isset($_POST['first_name']) && isset($_POST['middle_name'])) 
    {
        $result6 = "<p>" . displayFullName($_POST['last_name'], $_POST['first_name'], $_POST['middle_name']) . "</p>";
    }
}
?>



<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Задания</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .task { border: 1px solid #ccc; padding: 15px; margin: 10px 0; border-radius: 5px; }
        h2 { color: #333; }
        form { margin: 10px 0; }
        input[type="text"], input[type="number"] { padding: 5px; margin: 5px; }
        input[type="submit"] { padding: 8px 15px; background: #007bff; color: white; border: none; border-radius: 3px; cursor: pointer; }
        input[type="submit"]:hover { background: #0056b3; }
        .result { background: #f8f9fa; padding: 10px; border-left: 4px solid #007bff; margin: 10px 0; }
    </style>
</head>
<body>

    <!-- Задание 1 -->
    <div class="task">
        <h2>Задание 1: Сумма цифр числа</h2>
        <form method="POST">
            <input type="number" name="task1_number" placeholder="Введите число" required>
            <input type="submit" value="Вычислить">
        </form>
        <div class="result"><?= $result1 ?></div>
    </div>

    <!-- Задание 2 -->
    <div class="task">
        <h2>Задание 2: Приветствие</h2>
        <form method="POST">
            <input type="text" name="task2_name" placeholder="Введите ваше имя" required>
            <input type="submit" value="Поприветствовать">
        </form>
        <div class="result"><?= $result2 ?></div>
    </div>

    <!-- Задание 3 -->
    <div class="task">
        <h2>Задание 3: Деление числа на 2</h2>
        <form method="POST">
            <input type="number" name="task3_number" placeholder="Введите число" required>
            <input type="submit" value="Вычислить итерации">
        </form>
        <div class="result"><?= $result3 ?></div>
    </div>

    <!-- Задание 4 -->
    <div class="task">
        <h2>Задание 4: Сумма трех чисел</h2>
        <form method="POST">
            <input type="number" name="task4_num1" placeholder="Число 1" step="any" required>
            <input type="number" name="task4_num2" placeholder="Число 2" step="any" required>
            <input type="number" name="task4_num3" placeholder="Число 3" step="any" required>
            <input type="submit" value="Сложить">
        </form>
        <div class="result"><?= $result4 ?></div>
    </div>

    <!-- Задание 5 -->
    <div class="task">
        <h2>Задание 5: День недели рождения</h2>
        <form method="POST">
            <input type="number" name="birth_year" placeholder="Год" min="1900" max="2100" required>
            <input type="number" name="birth_month" placeholder="Месяц" min="1" max="12" required>
            <input type="number" name="birth_day" placeholder="День" min="1" max="31" required>
            <input type="submit" value="Определить день недели">
        </form>
        <div class="result"><?= $result5 ?></div>
    </div>

    <!-- Задание 6 -->
    <div class="task">
        <h2>Задание 6: ФИО пользователя</h2>
        <form method="POST">
            <input type="text" name="last_name" placeholder="Фамилия" required>
            <input type="text" name="first_name" placeholder="Имя" required>
            <input type="text" name="middle_name" placeholder="Отчество" required>
            <input type="submit" value="Отправить">
        </form>
        <div class="result"><?= $result6 ?></div>
    </div>
</body>
</html>