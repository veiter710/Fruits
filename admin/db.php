<?php
$dsn = "mysql:host=localhost;dbname=lesson;charset=utf8mb4";

$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
    // echo "Подключение успешно" . "<br>";
} catch (\Exception $e) {
    echo "Ошибка подключения: " . $e->getMessage();
}
