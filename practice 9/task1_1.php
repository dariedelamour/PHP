<?php
declare(strict_types=1);

abstract class Figure
{
    abstract public function area(): float;

    abstract public function perimeter(): float;

    public function info(): string
    {
        return sprintf(
            '%s: S = %.2f, P = %.2f',
            static::class,
            $this->area(),
            $this->perimeter()
        );
    }

    public static function compareByArea(Figure $a, Figure $b): int
    {
        return $a->area() <=> $b->area();
    }
}

class Square extends Figure
{
    public function __construct(
        private float $side
    ) {
        if ($this->side <= 0) {
            throw new InvalidArgumentException('Сторона квадрата должна быть положительной.');
        }
    }

    public function area(): float
    {
        return $this->side ** 2;
    }

    public function perimeter(): float
    {
        return 4 * $this->side;
    }
}

class Triangle extends Figure
{
    public function __construct(
        private float $a,
        private float $b,
        private float $c
    ) {
        if ($this->a <= 0 || $this->b <= 0 || $this->c <= 0) {
            throw new InvalidArgumentException('Стороны треугольника должны быть положительными.');
        }
        if (
            $this->a + $this->b <= $this->c ||
            $this->a + $this->c <= $this->b ||
            $this->b + $this->c <= $this->a
        ) {
            throw new InvalidArgumentException('Треугольник с такими сторонами не существует.');
        }
    }

    public function area(): float
    {
        // Формула Герона: sqrt(p * (p - a) * (p - b) * (p - c))
        $semiPerimeter = $this->perimeter() / 2;
        $value = $semiPerimeter
            * ($semiPerimeter - $this->a)
            * ($semiPerimeter - $this->b)
            * ($semiPerimeter - $this->c);

        return sqrt(max(0.0, $value));
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }
}

class Circle extends Figure
{
    public function __construct(
        private float $radius
    ) {
        if ($this->radius <= 0) {
            throw new InvalidArgumentException('Радиус круга должен быть положительным.');
        }
    }

    public function area(): float
    {
        return pi() * ($this->radius ** 2);
    }

    public function perimeter(): float
    {
        return 2 * pi() * $this->radius;
    }
}

// Попытка создать объект абстрактного класса напрямую вызовет фатальную ошибку:
// Fatal error: Uncaught Error: Cannot instantiate abstract class Figure
// $figure = new Figure();

$figures = [
    new Circle(4.0),
    new Square(5.0),
    new Triangle(3.0, 4.0, 5.0),
    new Circle(2.0),
    new Square(2.5),
];

usort($figures, [Figure::class, 'compareByArea']);

echo 'Фигуры, отсортированные по возрастанию площади:' . PHP_EOL;
foreach ($figures as $figure) {
    echo ' - ' . $figure->info() . PHP_EOL;
}