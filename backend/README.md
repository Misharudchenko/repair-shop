# Бекенд API (PHP + SQLite)

GET /api/products.php повертає каталог у JSON. Дані беруться з SQLite (data/shop.db),
схема в schema.sql, початкові дані в seed.sql. База створюється автоматично.

Запуск (потрібен PHP 8 з розширенням pdo_sqlite):

    php -S localhost:8000 -t backend
