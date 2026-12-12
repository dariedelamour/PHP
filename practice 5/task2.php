<?php

declare(strict_types=1);

$discount = 0.9;

$applyDiscount = fn(float|int $price): float => $price * $discount;

echo "Цены со скидкой 10%:" . PHP_EOL;
echo $applyDiscount(1000) . PHP_EOL;
echo $applyDiscount(450) . PHP_EOL;

$discount = 0.5;

echo "После изменения \$discount на 0.5:" . PHP_EOL;
echo $applyDiscount(1000) . PHP_EOL;
echo $applyDiscount(450) . PHP_EOL;

$rate = 92.5;
$toRubles = fn(float|int $amount): float => $amount * $discount * $rate;

echo "Со скидкой 0.9 и курсом {$rate}: " . $toRubles(100) . PHP_EOL; // 100 * 0.9 * 92.5 = 8325