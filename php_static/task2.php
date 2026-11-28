<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/html; charset=utf-8');
}

// Вывод строки: в браузере — с <br>, в консоли — с обычным переводом строки
function out(string $s = ''): void
{
    echo htmlspecialchars($s), PHP_SAPI === 'cli' ? PHP_EOL : "<br>
";
}

// Задание 2. Класс «Математический калькулятор»

class MathHelper
{
    public static float $pi = 3.14159;

    public static function add(float $a, float $b): float
    {
        return $a + $b;
    }

    public static function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    public static function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    public static function divide(float $a, float $b): float
    {
        if ($b === 0.0) {
            throw new DivisionByZeroError('Деление на ноль невозможно');
        }
        return $a / $b;
    }

    public static function circleArea(float $r): float
    {
        return self::$pi * $r ** 2;
    }
}

// Ни одного объекта класса не создаётся
out('10 + 5 = ' . MathHelper::add(10, 5));
out('10 - 5 = ' . MathHelper::subtract(10, 5));
out('10 * 5 = ' . MathHelper::multiply(10, 5));
out('10 / 4 = ' . MathHelper::divide(10, 4));

try {
    out('10 / 0 = ' . MathHelper::divide(10, 0));
} catch (DivisionByZeroError $e) {
    out('Ошибка: ' . $e->getMessage());
}

out('pi = ' . MathHelper::$pi);
out('Площадь круга r=2: ' . MathHelper::circleArea(2));
out('Площадь круга r=10: ' . MathHelper::circleArea(10));
