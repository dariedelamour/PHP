<?php

declare(strict_types=1);

$square = fn(int|float $x): int|float => $x ** 2;

$isEven = fn(int $x): bool => $x % 2 === 0;

$greet = fn(string $name): string => "Привет, {$name}!";

$max = fn(int|float $a, int|float $b): int|float => $a > $b ? $a : $b;

echo $square(4) . PHP_EOL;
echo $square(-3) . PHP_EOL;

echo ($isEven(10) ? 'true' : 'false') . PHP_EOL;
echo ($isEven(7) ? 'true' : 'false') . PHP_EOL;

echo $greet('Дари') . PHP_EOL;
echo $greet('Мир') . PHP_EOL;

echo $max(12, 8) . PHP_EOL;
echo $max(-5, -2) . PHP_EOL;