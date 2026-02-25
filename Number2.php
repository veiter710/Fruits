<?php
// Массив товаров (минимум 8)
$products = [
    [
        "id" => 1,
        "name" => "Наушники",
        "price" => 3500,
        "category" => "Электроника",
        "rating" => 4.5,
        "in_stock" => true
    ],
    [
        "id" => 2,
        "name" => "Смартфон",
        "price" => 25000,
        "category" => "Электроника",
        "rating" => 4.8,
        "in_stock" => true
    ],
    [
        "id" => 3,
        "name" => "Книга 'PHP для начинающих'",
        "price" => 850,
        "category" => "Книги",
        "rating" => 4.2,
        "in_stock" => true
    ],
    [
        "id" => 4,
        "name" => "Футболка",
        "price" => 1200,
        "category" => "Одежда",
        "rating" => 4.0,
        "in_stock" => false
    ],
    [
        "id" => 5,
        "name" => "Ноутбук",
        "price" => 55000,
        "category" => "Электроника",
        "rating" => 4.7,
        "in_stock" => true
    ],
    [
        "id" => 6,
        "name" => "Кофеварка",
        "price" => 4500,
        "category" => "Техника для дома",
        "rating" => 4.3,
        "in_stock" => true
    ],
    [
        "id" => 7,
        "name" => "Рюкзак",
        "price" => 2800,
        "category" => "Аксессуары",
        "rating" => 4.6,
        "in_stock" => true
    ],
    [
        "id" => 8,
        "name" => "Планшет",
        "price" => 18000,
        "category" => "Электроника",
        "rating" => 4.4,
        "in_stock" => false
    ]
];

// Функция для вывода товаров
function printProducts($products, $title) {
    echo "<h3>$title</h3>";
    echo "<pre>";
    foreach ($products as $product) {
        echo "ID: " . $product['id'] . " | ";
        echo "Название: " . $product['name'] . " | ";
        echo "Цена: " . $product['price'] . " руб | ";
        echo "Категория: " . $product['category'] . " | ";
        echo "Рейтинг: " . $product['rating'] . " | ";
        echo "В наличии: " . ($product['in_stock'] ? 'Да' : 'Нет');
        echo "\n";
    }
    echo "</pre>";
}

// Вывод исходного массива
printProducts($products, "Исходный каталог:");

// Сортировка по цене (возрастание)
function comparePriceApp($a, $b) {

    if( $a['price'] == $b['price']){
        return 0;
    }
    elseif ($a['price'] < $b['price']){
        return -1;
    }
    else{
        return 1;
    }
}

// Сортировка по цене (возрастание) Вывод
$arrApp = $products;
usort($arrApp, 'comparePriceApp');
printProducts($arrApp, "Сортировка по цене (возрастание):");

// Сортировка по цене (убывание)
function comparePriceDown($a, $b) {
    if ( $a['price'] == $b['price'] ){
        return 0;
    }
    elseif( $a['price'] < $b['price'] ){
        return 1;
    }
    else{
        return -1;
    }
}

// Сортировка по цене (убывание) Вывод
$arrDown = $products;
usort($arrDown, 'comparePriceDown');
printProducts($arrDown, 'Сортировка по цене (убывание):');

function compareRating($a, $b) {
    if ( $a['rating'] == $b['rating']){
        return 0;
    }
    elseif( $a['rating'] < $b['rating'] ){
        return 1;
    }
    else{
        return -1;
    }
}

$arrRating = $products;
usort($arrRating, 'compareRating');
printProducts($arrRating, 'Сортировка по рейтингу:');

?>

