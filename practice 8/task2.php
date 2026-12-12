<?php
declare(strict_types=1);

class Cart
{
    /** @var array<string, float> */
    private array $items = [];

    /**
     * @param array<string, float|int> $initialItems
     */
    public function __construct(array $initialItems = [])
    {
        foreach ($initialItems as $name => $price) {
            $this->addItem((string) $name, (float) $price);
        }
    }

    public function addItem(string $name, float $price): void
    {
        if ($price < 0) {
            throw new InvalidArgumentException("Цена товара «{$name}» не может быть отрицательной.");
        }

        $this->items[$name] = $price;
    }

    public function removeItem(string $name): void
    {
        if (isset($this->items[$name])) {
            unset($this->items[$name]);
        }
    }

    public function getTotal(): float
    {
        return array_sum($this->items);
    }

    public function __destruct()
    {
        $count = count($this->items);
        $total = $this->getTotal();
        echo "Корзина закрыта. Товаров: {$count}, сумма: {$total} руб.<br>";
    }
}

$cart = new Cart([
    'Книга' => 500,
    'Кружка' => 350,
]);

$cart->addItem('Рюкзак', 2500);
$cart->addItem('Блокнот', 150);
$cart->removeItem('Кружка');

echo 'Текущая сумма корзины: ' . $cart->getTotal() . ' руб.<br>';

try {
    $cart->addItem('Ошибка-товар', -100);
} catch (InvalidArgumentException $e) {
    echo 'Поймано исключение: ' . $e->getMessage() . '<br>';
}
