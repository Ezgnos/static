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

// Задание 4. self:: и static::

class BaseModel
{
    protected static string $table = 'base';

    // static:: — позднее статическое связывание: берётся класс, у которого вызвали метод
    public static function getTable(): string
    {
        return static::$table;
    }

    // self:: — всегда класс, в котором написан метод (здесь BaseModel)
    public static function getTableSelf(): string
    {
        return self::$table;
    }
}

class User extends BaseModel
{
    protected static string $table = 'users';
}

class Order extends BaseModel
{
    protected static string $table = 'orders';
}

out('BaseModel::getTable() = ' . BaseModel::getTable());
out('User::getTable()      = ' . User::getTable());
out('Order::getTable()     = ' . Order::getTable());

out('');
out('Те же вызовы с self:: вместо static::');
out('BaseModel::getTableSelf() = ' . BaseModel::getTableSelf());
out('User::getTableSelf()      = ' . User::getTableSelf());
out('Order::getTableSelf()     = ' . Order::getTableSelf());
