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

// Задание 1. Счётчик объектов

class Product
{
    public static int $total = 0; // общее для всех объектов, принадлежит классу

    public function __construct(public string $name)
    {
        self::$total++;
    }

    public static function getTotal(): int
    {
        return self::$total;
    }
}

$products = [];
foreach (['Книга', 'Ручка', 'Тетрадь', 'Линейка', 'Карандаш'] as $name) {
    $products[] = new Product($name);
}

// Обращаемся к классу, а не к объекту
out('Создано товаров: ' . Product::getTotal());

out('До unset():    ' . Product::getTotal());
unset($products[0]);
out('После unset(): ' . Product::getTotal());

/*
 * Почему счётчик не изменился: $total принадлежит классу, а не объекту. Он увеличивается
 * только в конструкторе, а unset() лишь уничтожает один объект; никто не уменьшает счётчик.
 * Чтобы считать именно «живые» объекты, счётчик нужно уменьшать в деструкторе (см. ниже).
 */

// Дополнительно: счётчик «живых» объектов с деструктором
class TrackedProduct
{
    private static int $alive = 0;

    public function __construct(public string $name)
    {
        self::$alive++;
    }

    public function __destruct()
    {
        self::$alive--;
    }

    public static function getAlive(): int
    {
        return self::$alive;
    }
}

$items = [new TrackedProduct('A'), new TrackedProduct('B'), new TrackedProduct('C')];
out('');
out('TrackedProduct, живых объектов: ' . TrackedProduct::getAlive());
unset($items[0]); // на объект больше нет ссылок — вызывается __destruct()
out('После unset():                 ' . TrackedProduct::getAlive());
