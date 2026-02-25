<?php
session_start();

// Проверяем авторизацию
if(!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

// Проверяем метод запроса
if($_SERVER["REQUEST_METHOD"] != 'POST') {
    header('Location: account.php');
    exit();
}

// Получаем данные товара
$product_id = $_POST['product_id'] ?? null;
$product_name = $_POST['product_name'] ?? null;
$product_price = $_POST['product_price'] ?? null;

if (isset($_SESSION['cart'][$product_id])) {
    // Если товар уже есть, увеличиваем количество
    $_SESSION['cart'][$product_id]['quantity']++;
} else {
    // Если товара нет, добавляем новый
    $_SESSION['cart'][$product_id] = [
        'name' => $product_name,
        'price' => $product_price,
        'quantity' => 1
    ];
}

// обратно на страницу с товарами
header('Location: account.php');
exit();






?>