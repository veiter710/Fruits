<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (!isset($_SESSION['user']))
{
    header('Location: index.php');
}

class Product
{
    protected $name;
    protected $price;
    protected $description;
    protected $smile;
    protected $quant;
    protected $quant_value;

    public function __construct($name, $price, $description, $smile, $quant, $quant_value)
    {
        $this->name = $name;
        $this->price = $price;
        $this->description = $description;
        $this->smile = $smile;
        $this->quant = $quant;
        $this->quant_value = $quant_value;
    }

    public function getQuant()
    {
        return 'Количество:' . $this->quant . ' ' . $this->quant_value;
    }

    public function getName()
    {
        return  $this->name;
    }

    public function getPrice()
    {
        // return 'Цена:' . $this->price . '₽';-- мненяю из-за того что выходит ошибка
        return $this->price;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getSmile()
    {
        return $this->smile;
    }
}

$products = [
    1 => [
            'name' => 'Яблоко',
            'price' => 100,
            'description' => 'Красное и сочное',
            'smile' => '🍎',
            'quant' => 1,
            'quant_value' => 'кг'
        ],
    2 => [
            'name' => 'Банан',
            'price' => 150,
            'description' => 'Сладкий и спелый',
            'smile' => '🍌',
            'quant' => 1,
            'quant_value' => 'кг'
        ],
    3 => [
            'name' => 'Апельсин',
            'price' => 120,
            'description' => 'Богат витамином C',
            'smile' => '🍊',
            'quant' => 1,
            'quant_value' => 'кг'
        ],
    4 => [
            'name' => 'Вода Тбау',
            'price' => 30,
            'description' => 'Сочная и сладкая',
            'smile' => '💧',
            'quant' => 0.5,
            'quant_value' => 'мл'
        ],
    5 => [
            'name' => 'Киви',
            'price' => 180,
            'description' => 'Зеленый и кисловатый',
            'smile' => '🥝',
            'quant' => 1,
            'quant_value' => 'кг'
        ],
    6 => [
            'name' => 'Манго',
            'price' => 250,
            'description' => 'Тропический фрукт',
            'smile' => '🥭',
            'quant' => 1,
            'quant_value' => 'кг'
        ],
    7 => [
            'name' => 'Ананас',
            'price' => 300,
            'description' => 'Король тропиков',
            'smile' => '🍍',
            'quant' => 1,
            'quant_value' => 'кг'
        ],
    8 => [
            'name' => 'Персик',
            'price' => 140,
            'description' => 'Бархатистый и сладкий',
            'smile' => '🍑',
            'quant' => 1,
            'quant_value' => 'кг'
        ],
    9 => [
            'name' => 'Виноград',
            'price' => 200,
            'description' => 'Кишмиш без косточек',
            'smile' => '🍇',
            'quant' => 1,
            'quant_value' => 'кг'
        ],
    10 => [
            'name' => 'Лимон',
            'price' => 90,
            'description' => 'Кислый, но полезный',
            'smile' => '🍋',
            'quant' => 1,
            'quant_value' => 'кг'
        ],
];

// $cartCount = array_sum($products);

$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $cartCount += $item['quantity'];
}

$productsObjects = [];

foreach($products as $product)
{
  $productsObjects[] = new Product(
    $product['name'],
    $product['price'],
    $product['description'],
    $product['smile'],
    $product['quant'],
    $product['quant_value'],
  );
}


// print_r($productsObjects)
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
        <?php foreach ($productsObjects as $id => $product)
            {   ?>
                    <div class="product-card">
                        <div class="product-sm"><?= $product->getSmile() ?></div>
                        <div class="product-name"><?= $product->getName() ?></div>
                        <div class="product-price">Цена: <?= $product->getPrice() ?>₽</div>
                        <p> <?= $product->getQuant() ?></p>
                        <div class="product-description"><?= $product->getDescription() ?></div>

                        <form action="add-to-cart.php" method="POST">
                            <input type="hidden" name="product_id" value="<?= $id ?>">
                            <input type="hidden" name="product_name" value="<?= $product->getName() ?>">
                            <input type="hidden" name="product_price" value="<?= $product->getPrice() ?>">
                            <button type="submit" class="add-to-cart">Добавить в корзину</button>
                        </form>
                    </div>

                <?php
            }
            ?>
    </div>


</body>
</html>