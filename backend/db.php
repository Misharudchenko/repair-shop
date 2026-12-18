<?php
// Підключення до SQLite. Файл бази створюється й заповнюється автоматично при першому запиті.
function getDb(): PDO {
    $file = __DIR__ . '/data/shop.db';
    if (!is_dir(dirname($file))) mkdir(dirname($file), 0775, true);
    $pdo = new PDO('sqlite:' . $file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
    if ((int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
        $pdo->exec(file_get_contents(__DIR__ . '/seed.sql'));
    }
    return $pdo;
}
