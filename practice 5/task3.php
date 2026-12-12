<?php

declare(strict_types=1);

$products = [
    ['title' => 'Книга', 'price' => 500],
    ['title' => 'Рюкзак', 'price' => 2500],
    ['title' => 'Кружка', 'price' => 350],
    ['title' => 'Наушники', 'price' => 4200],
    ['title' => 'Блокнот', 'price' => 150],
];

// 1. массив строк вида "книга за 500р"
$formatted = array_map(
    fn(array $item): string => "{$item['title']} {$item['price']} руб.",
    $products
);
echo "Строки товаров:" . PHP_EOL;
echo implode(PHP_EOL, $formatted) . PHP_EOL . PHP_EOL;

// 2. товары дороже 1000р
$expensive = array_filter(
    $products,
    fn(array $item): bool => $item['price'] > 1000
);
$expensiveTitles = array_map(
    fn(array $item): string => $item['title'],
    $expensive
);
echo "Дороже 1000 руб.: " . implode(', ', $expensiveTitles) . PHP_EOL . PHP_EOL;

// 3. общая стоимость
$totalPrice = array_reduce(
    $products,
    fn(int|float $sum, array $item): int|float => $sum + $item['price'],
    0
);
echo "Общая стоимость: {$totalPrice} руб." . PHP_EOL . PHP_EOL;

// 4. скидка 15%
$discountedProducts = array_map(
    fn(array $item): array => [
        'title' => $item['title'],
        'price' => $item['price'] * 0.85,
    ],
    $products
);

echo "Товары со скидкой 15%:" . PHP_EOL;
print_r($discountedProducts);