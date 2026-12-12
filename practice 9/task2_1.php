<?php
declare(strict_types=1);

interface NotificationInterface
{
    public const int MAX_LENGTH = 250;

    public function send(string $recipient, string $message): bool;

    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): bool
    {
        if (!str_contains($recipient, '@')) {
            return false;
        }

        if (mb_strlen($message) > self::MAX_LENGTH) {
            return false;
        }

        return true;
    }

    public function getChannelName(): string
    {
        return 'Email';
    }
}

class SmsNotification implements NotificationInterface
{
    private const int SMS_MAX_LENGTH = 70;

    public function send(string $recipient, string $message): bool
    {
        if (!str_starts_with($recipient, '+')) {
            return false;
        }

        if (mb_strlen($message) > self::SMS_MAX_LENGTH) {
            return false;
        }

        return true;
    }

    public function getChannelName(): string
    {
        return 'SMS';
    }
}

class PushNotification implements NotificationInterface
{
    private string $lastDeliveredMessage = '';

    public function send(string $recipient, string $message): bool
    {
        $this->lastDeliveredMessage = mb_strlen($message) > self::MAX_LENGTH
            ? mb_substr($message, 0, self::MAX_LENGTH)
            : $message;

        return true;
    }

    public function getChannelName(): string
    {
        return 'Push';
    }

    public function getLastDeliveredMessage(): string
    {
        return $this->lastDeliveredMessage;
    }
}

class NotificationService
{
    /**
     * @param array<int, NotificationInterface> $channels
     */
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        echo sprintf(
            "Рассылка для «%s» (длина сообщения: %d симв.):" . PHP_EOL,
            $recipient,
            mb_strlen($message)
        );

        foreach ($channels as $channel) {
            $ok = $channel->send($recipient, $message);
            $name = $channel->getChannelName();

            if ($ok) {
                $extra = '';
                if ($channel instanceof PushNotification && mb_strlen($message) > NotificationInterface::MAX_LENGTH) {
                    $extra = ' (обрезано до ' . NotificationInterface::MAX_LENGTH . ' симв.)';
                }
                echo "  [{$name}]: успешно{$extra}" . PHP_EOL;
                continue;
            }

            $reason = match ($channel::class) {
                EmailNotification::class => !str_contains($recipient, '@')
                    ? 'некорректный адрес получателя (нет @)'
                    : 'сообщение длиннее ' . NotificationInterface::MAX_LENGTH . ' символов',
                SmsNotification::class => !str_starts_with($recipient, '+')
                    ? 'номер телефона должен начинаться с +'
                    : 'сообщение длиннее 70 символов',
                default => 'неизвестная ошибка отправки',
            };

            echo "  [{$name}]: ошибка — {$reason}" . PHP_EOL;
        }
    }
}

$service = new NotificationService();
$channels = [
    new EmailNotification(),
    new SmsNotification(),
    new PushNotification(),
];

$shortMessage = 'Ваш заказ №42 подтверждён и готовится к отправке.';
$longMessage = str_repeat('Важное обновление системы. ', 15); // > 250 символов

$service->sendAll($channels, 'user@example.com', $shortMessage);
echo PHP_EOL;
$service->sendAll($channels, 'user@example.com', $longMessage);
echo PHP_EOL;
$service->sendAll($channels, '+79991234567', $shortMessage);