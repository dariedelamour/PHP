<?php
declare(strict_types=1);

interface Shape
{
    public function area(): float;
    public function perimeter(): float;
}

class Rectangle implements Shape
{
    public function __construct(
        private float $width,
        private float $height
    ) {}

    public function area(): float
    {
        return $this->width * $this->height;
    }

    public function perimeter(): float
    {
        return 2 * ($this->width + $this->height);
    }
}

class Circle implements Shape
{
    public function __construct(
        private float $radius
    ) {}

    public function area(): float
    {
        return pi() * ($this->radius ** 2);
    }

    public function perimeter(): float
    {
        return 2 * pi() * $this->radius;
    }
}

// массив разных фигур
$shapes = [
    new Rectangle(4.0, 6.0),
    new Circle(5.0),
    new Rectangle(2.5, 8.0),
    new Circle(3.2),
];

foreach ($shapes as $shape) {
    $className = $shape::class;
    echo sprintf(
        "%s -> Площадь: %.2f, Периметр: %.2f" . PHP_EOL,
        $className,
        $shape->area(),
        $shape->perimeter()
    );
}