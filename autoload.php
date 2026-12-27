<?php

declare(strict_types=1);

/** For projects without Composer, such as a shop module that ships this folder. */
spl_autoload_register(static function (string $class): void {
    $prefix = 'Ecoparcel\\Sdk\\';
    $file = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (str_starts_with($class, $prefix) && is_file($file)) {
        require $file;
    }
});
