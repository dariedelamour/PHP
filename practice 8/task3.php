<?php
declare(strict_types=1);

class Employee
{
    public function __construct(
        protected string $name,
        protected float $salary
    ) {}

    public function getInfo(): string
    {
        return "Сотрудник: {$this->name}, зарплата: {$this->salary} руб.";
    }
}

class Manager extends Employee
{
    public function __construct(
        string $name,
        float $salary,
        private string $department
    ) {
        parent::__construct($name, $salary);
    }

    public function getInfo(): string
    {
        return "Менеджер: {$this->name}, отдел: {$this->department}, зарплата: {$this->salary} руб.";
    }

    public function __destruct()
    {
        echo "Менеджер {$this->name} освобождён от должности<br>";
    }
}

$staff = [
    new Employee('Оптилон Дарков', 75000),
    new Manager('Егор Настоящий', 120000, 'Отдел разработки'),
    new Employee('Мартин', 82000),
];

foreach ($staff as $person) {
    echo $person->getInfo() . '<br>';
}

echo '<br>Завершение скрипта:<br>';