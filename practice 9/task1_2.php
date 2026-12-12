<?php
declare(strict_types=1);

abstract class Product
{
    public function __construct(
        protected string $title,
        protected float $price
    ) {
        if ($this->price < 0) {
            throw new InvalidArgumentException('Цена товара не может быть отрицательной.');
        }
    }

    abstract public function getDeliveryCost(): float;

    abstract public function getCategory(): string;

    public function getTotalPrice(): float
    {
        return $this->price + $this->getDeliveryCost();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): float
    {
        return $this->price;
    }
}

class Book extends Product
{
    public function getCategory(): string
    {
        return 'Книги';
    }

    public function getDeliveryCost(): float
    {
        return $this->price >= 1000.0 ? 0.0 : 300.0;
    }
}

class Appliance extends Product
{
    public function getCategory(): string
    {
        return 'Бытовая техника';
    }

    public function getDeliveryCost(): float
    {
        return max(500.0, $this->price * 0.05);
    }
}

class DigitalProduct extends Product
{
    public function getCategory(): string
    {
        return 'Цифровой товар';
    }

    public function getDeliveryCost(): float
    {
        return 0.0;
    }
}

/**
 * @param array<int, Product> $products
 */
function printCart(array $products): void
{
    $grandTotal = 0.0;

    echo '=== СОДЕРЖИМОЕ КОРЗИНЫ ===' . PHP_EOL;
    foreach ($products as $product) {
        $delivery = $product->getDeliveryCost();
        $total = $product->getTotalPrice();
        $grandTotal += $total;

        echo sprintf(
            "Товар: %s | Категория: %s | Цена: %.2f руб. | Доставка: %.2f руб. | Итого: %.2f руб." . PHP_EOL,
            $product->getTitle(),
            $product->getCategory(),
            $product->getPrice(),
            $delivery,
            $total
        );
    }
    echo '---------------------------' . PHP_EOL;
    echo sprintf('Общая сумма корзины: %.2f руб.' . PHP_EOL, $grandTotal);
}

$cart = [
    new Book('PHP и современные паттерны', 850.0),
    new Appliance('Кофемашина', 18000.0),
    new DigitalProduct('Курс по дизайну интерфейсов', 4900.0),
];

printCart($cart);