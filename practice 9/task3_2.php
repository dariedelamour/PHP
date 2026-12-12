<?php

declare(strict_types=1);

trait HtmlRenderTrait
{
    /**
     * @param array<int, string> $data
     */
    public function render(array $data): string
    {
        $items = array_map(
            static fn(string $line): string => '<p>' . htmlspecialchars($line, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>',
            $data
        );

        return implode('', $items);
    }

    public function getFormat(): string
    {
        return 'HTML';
    }
}

trait PlainRenderTrait
{
    /**
     * @param array<int, string> $data
     */
    public function render(array $data): string
    {
        return implode(PHP_EOL, $data);
    }

    public function getFormat(): string
    {
        return 'Plain text';
    }
}

trait IdentifiableTrait
{
    abstract public function getId(): int;

    public function getLabel(): string
    {
        return 'Объект #' . $this->getId();
    }
}

class Document
{
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        // Без insteadof PHP выдаст фатальную ошибку компиляции/выполнения из-за конфликта
        // одноимённых методов render() и getFormat() в двух подключённых трейтах.
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        // Меняем видимость getLabel() на private внутри класса Document
        IdentifiableTrait::getLabel as private;
    }

    public function __construct(
        private int $id
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function printLabel(): void
    {
        echo $this->getLabel() . PHP_EOL;
    }
}

$doc = new Document(77);
$lines = ['Первый абзац отчёта', 'Второй абзац отчёта'];

echo 'Метка документа: ';
$doc->printLabel();

echo 'Формат по умолчанию: ' . $doc->getFormat() . PHP_EOL;
echo 'HTML-рендер: ' . $doc->render($lines) . PHP_EOL;

echo 'Формат plain: ' . $doc->getPlainFormat() . PHP_EOL;
echo 'Plain-рендер:' . PHP_EOL . $doc->renderPlain($lines) . PHP_EOL;