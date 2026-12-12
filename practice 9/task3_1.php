<?php

declare(strict_types=1);

trait DiscountableTrait
{
    protected float $discountPercent = 0.0;

    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void
    {
        if ($percent < 0.0 || $percent > 90.0) {
            throw new InvalidArgumentException('Скидка должна быть в диапазоне от 0 до 90%.');
        }

        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float
    {
        $base = $this->getBasePrice();
        return $base * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string
    {
        return sprintf(
            'Скидка %.0f%%: %.2f руб. -> %.2f руб.',
            $this->discountPercent,
            $this->getBasePrice(),
            $this->getFinalPrice()
        );
    }
}

class Course
{
    use DiscountableTrait;

    public function __construct(
        private string $title,
        private float $basePrice
    ) {}

    public function getBasePrice(): float
    {
        return $this->basePrice;
    }
}

class Subscription
{
    use DiscountableTrait;

    public function __construct(
        private string $planName,
        private float $monthlyPrice,
        private int $months
    ) {}

    public function getBasePrice(): float
    {
        return $this->monthlyPrice * $this->months;
    }
}

$course = new Course('Веб-разработка на PHP 8', 12000.0);
$course->setDiscount(15.0);

$subscription = new Subscription('Pro-доступ', 790.0, 6);
$subscription->setDiscount(25.0);

echo 'Курс: ' . $course->getDiscountInfo() . PHP_EOL;
echo 'Подписка: ' . $subscription->getDiscountInfo() . PHP_EOL . PHP_EOL;

// проверка установки скидки 95%
try {
    $course->setDiscount(95.0);
} catch (InvalidArgumentException $e) {
    echo 'Ошибка установки скидки: ' . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . 'Используемые трейты:' . PHP_EOL;
print_r(class_uses($course));
print_r(class_uses($subscription));