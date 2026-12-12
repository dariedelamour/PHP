<?php

declare(strict_types=1);

// назван LoggerTrait, чтобы не конфликтовать с интерфейсом Loggable из task2.php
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

// часть А. конфликт методов
trait JsonExporter
{
    public function describe(): string
    {
        return json_encode([
            'format' => 'json',
            'title' => $this->title ?? 'Отчёт',
        ], JSON_UNESCAPED_UNICODE);
    }
}

trait XmlExporter
{
    public function describe(): string
    {
        $title = $this->title ?? 'Отчёт';
        return "<report><format>xml</format><title>{$title}</title></report>";
    }
}

class Report
{
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter;
        XmlExporter::describe as describeAsXml;
    }

    public function __construct(
        private string $title
    ) {}
}

// часть Б. композиция трейтов
trait CrudOperations
{
    use LoggerTrait;

    public function create(string $entity): void
    {
        $this->log("CREATE: создана запись «{$entity}»");
    }

    public function read(int $id): string
    {
        $this->log("READ: прочитана запись #{$id}");
        return "Данные записи #{$id}";
    }

    public function update(int $id, string $entity): void
    {
        $this->log("UPDATE: обновлена запись #{$id} -> «{$entity}»");
    }

    public function delete(int $id): void
    {
        $this->log("DELETE: удалена запись #{$id}");
    }
}

class Product
{
    use CrudOperations;

    public function __construct(
        private string $name
    ) {
        $this->create($this->name);
    }
}

echo 'Часть А: Report' . PHP_EOL;
$report = new Report('Итоги месяца');
echo 'По умолчанию (JSON): ' . $report->describe() . PHP_EOL;
echo 'Псевдоним (XML): ' . $report->describeAsXml() . PHP_EOL;

echo PHP_EOL . 'Часть Б: Product' . PHP_EOL;
$product = new Product('Рюкзак');
echo $product->read(1) . PHP_EOL;
$product->update(1, 'Рюкзак городской');
$product->delete(1);
echo 'Логи из вложенного LoggerTrait:' . PHP_EOL;
$product->printLogs();