<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (!isset($_SESSION['user']))
{
    header('Location: index.php');
}

$products = [
    1 => ['name' => 'Яблоко', 'price' => 100, 'description' => 'Красное и сочное', 'smile' => '🍎'],
    2 => ['name' => 'Банан', 'price' => 150, 'description' => 'Сладкий и спелый', 'smile' => '🍌'],
    3 => ['name' => 'Апельсин', 'price' => 120, 'description' => 'Богат витамином C', 'smile' => '🍊'],
    4 => ['name' => 'Груша', 'price' => 130, 'description' => 'Сочная и сладкая', 'smile' => '🍐'],
    5 => ['name' => 'Киви', 'price' => 180, 'description' => 'Зеленый и кисловатый', 'smile' => '🥝'],
    6 => ['name' => 'Манго', 'price' => 250, 'description' => 'Тропический фрукт', 'smile' => '🥭'],
    7 => ['name' => 'Ананас', 'price' => 300, 'description' => 'Король тропиков', 'smile' => '🍍'],
    8 => ['name' => 'Персик', 'price' => 140, 'description' => 'Бархатистый и сладкий', 'smile' => '🍑'],
    9 => ['name' => 'Виноград', 'price' => 200, 'description' => 'Кишмиш без косточек', 'smile' => '🍇'],
    10 => ['name' => 'Лимон', 'price' => 90, 'description' => 'Кислый, но полезный', 'smile' => '🍋'],
];

// $cartCount = array_sum($products);

$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $cartCount += $item['quantity'];
}
?>
<!-- <div>

    <form action="logout.php" method="POST">
        <button type="submit">Выйти</button>
    </form>
</div> -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Фруктовый Магазин</title>
    <style>
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: #f5f5f5;
            margin-bottom: 30px;
        }

        .user-info {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .cart-link {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
        }

        .products-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .product-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .product-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        .product-price {
            font-size: 18px;
            color: #4CAF50;
            margin-bottom: 10px;
        }

        .product-description {
            color: #666;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .add-to-cart {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }

        .add-to-cart:hover {
            background-color: #45a049;
        }

          .logout-form button {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .logout-form button:hover {
            background-color: #da190b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Фруктовый Магазин</h1>
        <div class="user-info">
            <span>Добро пожаловать - <?= $_SESSION['user']['name'] ?>!</span>
            <a href="cart.php" class="cart-link">Корзина - <?= $cartCount ?></a>
            <form action="logout.php" method="POST" class="logout-form">
                <button type="submit">Выйти</button>

            </form>
        </div>
    </div>

    <div class="products-container">
        <?php foreach ($products as $id => $product){ ?>
           <div class="product-card">
                <div class="product-sm"><?= $product['smile'] ?></div>
                <div class="product-name"><?= $product['name'] ?></div>
                <div class="product-price"><?= $product['price'] ?>₽</div>
                <div class="product-description"><?= $product['description'] ?></div>

                <form action="add-to-cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?= $id ?>">
                    <input type="hidden" name="product_name" value="<?= $product['name'] ?>">
                    <input type="hidden" name="product_price" value="<?= $product['price'] ?>">
                    <button type="submit" class="add-to-cart">Добавить в корзину</button>
                </form>
           </div>

        <?php } ?>
    </div>


</body>
</html>