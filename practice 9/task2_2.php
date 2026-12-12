<?php
declare(strict_types=1);

interface ValidatorInterface
{
    public function validate(mixed $value): bool;

    public function getErrorMessage(): string;
}

interface NamedInterface
{
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface
{
    private string $errorMessage = '';

    public function __construct(
        private int $minLength
    ) {}

    public function validate(mixed $value): bool
    {
        if (!is_string($value)) {
            $this->errorMessage = 'Значение должно быть строкой.';
            return false;
        }

        if (mb_strlen($value) < $this->minLength) {
            $this->errorMessage = "Длина должна быть не менее {$this->minLength} символов.";
            return false;
        }

        $this->errorMessage = '';
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }

    public function getName(): string
    {
        return "MinLengthValidator(min={$this->minLength})";
    }
}

class RangeValidator implements ValidatorInterface, NamedInterface
{
    private string $errorMessage = '';

    public function __construct(
        private int|float $min,
        private int|float $max
    ) {}

    public function validate(mixed $value): bool
    {
        if (!is_int($value) && !is_float($value)) {
            $this->errorMessage = 'Значение должно быть числом.';
            return false;
        }

        if ($value < $this->min || $value > $this->max) {
            $this->errorMessage = "Число должно быть в диапазоне от {$this->min} до {$this->max}.";
            return false;
        }

        $this->errorMessage = '';
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }

    public function getName(): string
    {
        return "RangeValidator([{$this->min}, {$this->max}])";
    }
}

class EmailValidator implements ValidatorInterface, NamedInterface
{
    private string $errorMessage = '';

    public function validate(mixed $value): bool
    {
        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->errorMessage = 'Некорректный формат адреса электронной почты.';
            return false;
        }

        $this->errorMessage = '';
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }

    public function getName(): string
    {
        return 'EmailValidator';
    }
}

/**
 * @param array<int, ValidatorInterface&NamedInterface> $validators
 */
function runValidation(array $validators, mixed $value): bool
{
    $displayValue = is_scalar($value) ? (string) $value : get_debug_type($value);
    echo "Проверка значения «{$displayValue}»:" . PHP_EOL;

    $allValid = true;
    foreach ($validators as $validator) {
        $isValid = $validator->validate($value);
        if ($isValid) {
            echo "  - {$validator->getName()}: OK" . PHP_EOL;
        } else {
            $allValid = false;
            echo "  - {$validator->getName()}: ОШИБКА ({$validator->getErrorMessage()})" . PHP_EOL;
        }
    }

    return $allValid;
}

$loginValidators = [new MinLengthValidator(5)];
$ageValidators = [new RangeValidator(18, 99)];
$emailValidators = [new EmailValidator()];

runValidation($loginValidators, 'dari_dev');
runValidation($loginValidators, 'abc');
echo PHP_EOL;

runValidation($ageValidators, 21);
runValidation($ageValidators, 15);
echo PHP_EOL;

runValidation($emailValidators, 'hello@example.com');
runValidation($emailValidators, 'not-an-email');