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

// Задание 3. Класс-хранилище настроек

class Config
{
    private static array $settings = [];

    public static function set(string $key, mixed $value): void
    {
        self::$settings[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return array_key_exists($key, self::$settings) ? self::$settings[$key] : $default;
    }

    public static function all(): array
    {
        return self::$settings;
    }

    // * Дополнительно
    public static function remove(string $key): void
    {
        unset(self::$settings[$key]);
    }
}

function printAll(): void
{
    foreach (Config::all() as $key => $value) {
        out("  {$key} = " . var_export($value, true));
    }
}

Config::set('app_name', 'Мой сайт');
Config::set('debug', true);
Config::set('version', '1.0');
Config::set('max_users', 100);

out('app_name: ' . Config::get('app_name'));
out('theme (нет ключа, по умолчанию): ' . Config::get('theme', 'light'));
out('Ключ отсутствует и default не задан: ' . var_export(Config::get('nope'), true));

out('');
out('Все настройки:');
printAll();

// *
Config::remove('debug');
out('');
out('После remove("debug"):');
printAll();

// Config::$settings — ошибка: свойство private, доступ только через методы класса
