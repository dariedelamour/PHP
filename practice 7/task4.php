<?php
declare(strict_types=1);

class BaseModel
{
    protected static string $table = 'base';

    public static function getTableWithStatic(): string
    {
        return static::$table;
    }

    public static function getTableWithSelf(): string
    {
        return self::$table;
    }
}

class User extends BaseModel
{
    protected static string $table = 'users';
}

class Order extends BaseModel
{
    protected static string $table = 'orders';
}

echo 'С использованием static::' . PHP_EOL;
echo 'BaseModel: ' . BaseModel::getTableWithStatic() . PHP_EOL;
echo 'User: ' . User::getTableWithStatic() . PHP_EOL;
echo 'Order: ' . Order::getTableWithStatic() . PHP_EOL;

echo PHP_EOL . 'С использованием self::' . PHP_EOL;
echo 'BaseModel: ' . BaseModel::getTableWithSelf() . PHP_EOL;
echo 'User: ' . User::getTableWithSelf() . PHP_EOL;
echo 'Order: ' . Order::getTableWithSelf() . PHP_EOL;