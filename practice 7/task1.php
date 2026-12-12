<?php
declare(strict_types=1);

class Product
{
    public static int $total = 0;

    public function __construct(
        private string $title
    ) {
        self::$total++;
    }

    public static function getTotal(): int
    {
        return self::$total;
    }
}

// создаём 5 объектов без обращения
new Product('Книга');
new Product('Рюкзак');
new Product('Кружка');
new Product('Наушники');
new Product('Блокнот');

echo 'Всего создано товаров: ' . Product::getTotal() . PHP_EOL;

$beforeUnset = Product::getTotal();
$tempProduct = new Product('Временный товар');
$afterCreate = Product::getTotal();

unset($tempProduct);
$afterUnset = Product::getTotal();

echo "Счётчик до создания 6-го товара: {$beforeUnset}" . PHP_EOL;
echo "Счётчик после создания 6-го товара: {$afterCreate}" . PHP_EOL;
echo "Счётчик после unset() объекта: {$afterUnset}" . PHP_EOL;
