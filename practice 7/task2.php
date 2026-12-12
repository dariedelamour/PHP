<?php
declare(strict_types=1);

class MathHelper
{
    public static float $pi = 3.14159;

    public static function add(float $a, float $b): float
    {
        return $a + $b;
    }

    public static function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    public static function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    public static function divide(float $a, float $b): float
    {
        if ($b === 0.0) {
            throw new DivisionByZeroError('Деление на ноль невозможно');
        }

        return $a / $b;
    }

    public static function circleArea(float $r): float
    {
        return self::$pi * ($r ** 2);
    }
}

echo 'Сложение (10 + 5): ' . MathHelper::add(10, 5) . PHP_EOL;
echo 'Вычитание (10 - 5): ' . MathHelper::subtract(10, 5) . PHP_EOL;
echo 'Умножение (10 * 5): ' . MathHelper::multiply(10, 5) . PHP_EOL;
echo 'Деление (10 / 4): ' . MathHelper::divide(10, 4) . PHP_EOL;
echo 'Площадь круга (r = 2): ' . MathHelper::circleArea(2) . PHP_EOL;

try {
    MathHelper::divide(10, 0);
} catch (DivisionByZeroError $e) {
    echo 'Ошибка при делении на ноль: ' . $e->getMessage() . PHP_EOL;
}