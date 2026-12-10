<?php
$products = [
    ['title' => 'Книга', 'price' => 500],
    ['title' => 'Рюкзак', 'price' => 2500],
    ['title' => 'Кружка', 'price' => 350],
    ['title' => 'Наушники', 'price' => 4200],
    ['title' => 'Блокнот', 'price' => 150],
];

//массив строк вида "Книга - 500 руб."
$strings = array_map(fn($p) => $p['title'] . ' - ' . $p['price'] . ' руб.', $products);
foreach ($strings as $str) {
    echo $str . "\n";
}

echo "\nТовары дороже 1000 руб.:\n";
$expensive = array_filter($products, fn($p) => $p['price'] > 1000);
foreach ($expensive as $p) {
    echo $p['title'] . "\n";
}

//общая стоимость всех товаров
$total = array_reduce($products, fn($sum, $p) => $sum + $p['price'], 0);
echo "\nОбщая стоимость: " . $total . " руб.\n";

//скидка 15% всем товарам
$withDiscount = array_map(fn($p) => [
    'title' => $p['title'],
    'price' => $p['price'] * 0.85
], $products);

echo "\nТовары со скидкой 15%:\n";
foreach ($withDiscount as $p) {
    echo $p['title'] . ' - ' . round($p['price'], 2) . " руб.\n";
}