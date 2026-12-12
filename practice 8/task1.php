<?php
declare(strict_types=1);

class User
{
    public function __construct(
        private string $login,
        private string $password,
        private string $email
    ) {}

    public function showInfo(): void
    {
        $maskedPassword = str_repeat('*', strlen($this->password));
        echo "Логин: {$this->login}<br>";
        echo "Пароль: {$maskedPassword}<br>";
        echo "Email: {$this->email}<br><br>";
    }

    public function __destruct()
    {
        echo "Пользователь {$this->login} удалён из системы<br>";
    }
}

$user1 = new User('darie_delamour', 'secret123', 'darie@mail.com');
$user2 = new User('kai_angel', 'viperr', 'viperr@mail.com');

$user1->showInfo();
$user2->showInfo();

unset($user1);

echo 'Скрипт завершается...<br>';