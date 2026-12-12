<?php
declare(strict_types=1);

// назван LoggerTrait, чтобы не конфликтовать с интерфейсом Loggable из 2 задания
trait LoggerTrait
{
    /** @var array<int, string> */
    private array $logs = [];

    public function log(string $message): void
    {
        $this->logs[] = '[' . date('Y-m-d H:i:s') . '] ' . $message;
    }

    public function printLogs(): void
    {
        foreach ($this->logs as $entry) {
            echo $entry . PHP_EOL;
        }
    }
}

trait Timestampable
{
    private ?string $createdAt = null;

    public function setCreatedAt(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
}

class Order
{
    use LoggerTrait, Timestampable;

    public function __construct(
        private string $item
    ) {
        $this->setCreatedAt();
        $this->log("Создан заказ: {$this->item}");
    }
}

class User
{
    use LoggerTrait;

    public function __construct(
        private string $name
    ) {
        $this->log("Зарегистрирован пользователь: {$this->name}");
    }
}

$order = new Order('Механическая клавиатура');
echo 'Время создания заказа: ' . $order->getCreatedAt() . PHP_EOL;
echo 'Логи заказа:' . PHP_EOL;
$order->printLogs();

echo PHP_EOL;

$user = new User('Дари');
echo 'Логи пользователя:' . PHP_EOL;
$user->printLogs();