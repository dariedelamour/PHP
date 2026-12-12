<?php
declare(strict_types=1);

class Config
{
    /** @var array<string, mixed> */
    private static array $settings = [];

    public static function set(string $key, mixed $value): void
    {
        self::$settings[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$settings[$key] ?? $default;
    }

    /** @return array<string, mixed> */
    public static function all(): array
    {
        return self::$settings;
    }

    public static function remove(string $key): void
    {
        unset(self::$settings[$key]);
    }
}

// задаём настройки
Config::set('app_name', 'StudyPortal');
Config::set('debug', false);
Config::set('items_per_page', 20);
Config::set('theme', 'dark');

// получаем существующую настройку и несуществующую со значением по умолчанию
echo 'app_name: ' . Config::get('app_name') . PHP_EOL;
echo 'timezone (default): ' . Config::get('timezone', 'Europe/Moscow') . PHP_EOL;

// удаляем настройку
Config::remove('debug');
echo 'debug после remove(): ' . var_export(Config::get('debug', 'removed'), true) . PHP_EOL;

// выводим
echo 'Все настройки:' . PHP_EOL;
print_r(Config::all());