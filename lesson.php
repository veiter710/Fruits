<?php
$dsn = "mysql:host=localhost;dbname=lesson;charset=utf8mb4";

$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
    echo "Подключение успешно" . "<br>";
} catch (\Exception $e) {
    echo "Ошибка подключения: " . $e->getMessage();
}

$stmt = $pdo->query("SELEct * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($products as $p) {
    echo $p['id'] . ". " . $p['title'] . "-" . $p['price'] . "<br>";
}

$stmt = $pdo->prepare("INSERT INTO products (title, price) VALUES (?, ?)");
$stmt->execute(["PineApple", 150]);

$stmt = $pdo->prepare("UPDATE products SET title = ?, price = ? WHERE id = ?");
$stmt->execute(["Mango", 200, 5]);

$stmt = $pdo->prepare("DELETE FROM products WHERE id > ?");
$stmt->execute([5]);
?>