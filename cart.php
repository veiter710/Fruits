<?php
session_start();

// Проверяем авторизацию
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

// Инициализируем корзину если её нет
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Обработка удаления товара
if (isset($_POST['remove_item'])) {
    $product_id = $_POST['product_id'];
    unset($_SESSION['cart'][$product_id]);
    header('Location: cart.php');
    exit();
}

// Обработка очистки корзины
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit();
}

// Подсчет общей суммы
$total_sum = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_sum += $item['price'] * $item['quantity'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина</title>
    <style>
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: #f5f5f5;
            margin-bottom: 30px;
        }

        .cart-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .cart-item-info {
            flex: 2;
        }

        .cart-item-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .cart-item-price {
            color: #4CAF50;
            margin-top: 5px;
        }

        .cart-item-quantity {
            flex: 1;
            text-align: center;
        }

        .cart-item-total {
            flex: 1;
            text-align: center;
            font-weight: bold;
            color: #4CAF50;
        }

        .remove-button {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        .remove-button:hover {
            background-color: #da190b;
        }

        .cart-summary {
            margin-top: 30px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
            text-align: right;
        }

        .total-sum {
            font-size: 24px;
            font-weight: bold;
            color: #4CAF50;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .back-link:hover {
            background-color: #45a049;
        }

        .clear-cart {
            background-color: #ff9800;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        }

        .clear-cart:hover {
            background-color: #e68a00;
        }

        .empty-cart {
            text-align: center;
            padding: 50px;
            color: #666;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Корзина</h1>
        <div class="user-info">
            <span><?= $_SESSION['user']['name'] ?></span>
            <a href="account.php" class="back-link">Вернуться к покупкам</a>
            <form action="logout.php" method="POST" style="display: inline;">
                <button class="remove-button">Выйти</button>
            </form>
        </div>
    </div>

    <div class="cart-container">
        <?php if(empty($_SESSION)): ?>
            <div class="empty-cart">
                <p>Ваша корзина пуста</p>
                <a href="account.php" class="back-link">К покупкам</a>
            </div>
        <?php else: ?>
            <?php foreach($_SESSION['cart'] as $id => $item) { ?>
                <div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-name"><?= $item['name'] ?></div>
                        <div class="cart-item-price"><?= $item['price'] ?> ₽ за шт.</div>
                    </div>

                    <form action="" method="POST" style="display: inline;">
                        <input type="hidden" name="product_id" value="<?= $id ?>">

                        <button type="submit" name="remove_item" class="remove-button">
                            Удалить
                        </button>
                    </form>

                </div>

                <div class="cart-item-quantity">
                    Количество: <?= $item['quantity'] ?>
                </div>
                <div class="cart-item-total">
                    <?= $item['price'] * $item['quantity'] ?> ₽
                </div>

            <?php } ?>

            <div class="cart-summary">
                <div>Итого: <span class="total-sum"><?= $total_sum ?> ₽</span></div>
                <form action="" method="POST" style="margin-top: 20px;">
                    <button type="submit" name="clear_cart" class="clear-cart">Очистить корзину</button>
                    <a href="account.php" class="back-link">Продолжить покупки</a>
                </form>
            </div>
            <?php endif; ?>
    </div>
</body>
</html>