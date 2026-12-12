<?php
declare(strict_types=1);
interface Loggable
{
    public function log(string $message): void;
    public function getLogs(): array;
}

interface Storable
{
    public function save(): bool;
    public function load(int $id): mixed;
}

class Article implements Loggable, Storable
{
    /** @var array<int, string> */
    private array $logs = [];

    public function __construct(
        private string $title,
        private string $text
    ) {
        $this->log("Создана статья «{$this->title}»");
    }

    public function log(string $message): void
    {
        $this->logs[] = '[' . date('Y-m-d H:i:s') . '] ' . $message;
    }

    public function getLogs(): array
    {
        return $this->logs;
    }

    public function save(): bool
    {
        // имитация сохранения статьи
        $this->log('Статья сохранена');
        return true;
    }

    public function load(int $id): mixed
    {
        $this->log("Запрошена загрузка статьи с ID #{$id}");
        return [
            'id' => $id,
            'title' => $this->title,
            'text' => $this->text,
            'stub' => true,
        ];
    }
}

function process(Storable $item): void
{
    $result = $item->save();
    echo 'Результат process(Storable): ' . ($result ? 'успешно сохранено' : 'ошибка') . PHP_EOL;
}

$article = new Article('Трейты и интерфейсы в PHP 8', 'Краткий конспект для практики.');
process($article);

$loaded = $article->load(101);
echo 'Загружено (заглушка): ' . json_encode($loaded, JSON_UNESCAPED_UNICODE) . PHP_EOL;

echo 'Логи статьи:' . PHP_EOL;
foreach ($article->getLogs() as $entry) {
    echo "  {$entry}" . PHP_EOL;
}