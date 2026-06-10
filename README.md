# Тестовое задание для Baltpoint

## Сущности

| Модель | Описание |
|--------|----------|
| `Theme` | Тематика услуги (Инфраструктура, Серверы, Телефония, Разработка) |
| `Service` | Услуга компании |

## Структура проекта

```
├── app/
│   ├── Http/Controllers/
│   │   └── ServiceController.php  # CRUD контроллер
│   └── Models/
│       ├── Service.php       # Модель услуги
│       └── Theme.php         # Модель тематики
├── database/
│   ├── migrations/           # Миграции таблиц
│   └── seeders/
│       └── DatabaseSeeder.php    # Наполнитель БД
├── public/css/
│   └── style.css             # Общие стили
├── resources/views/services/ # Шаблоны представлений
├── bootstrap.php             # Настройка Eloquent + хелперы
├── router.php                # Простой роутер + статика
├── migrate.php               # Миграции + seeders
└── composer.json             # Зависимости
```

## Технологии

- **PHP 8.3**
- **SQLite**
- **Illuminate Database v10** (Eloquent ORM)

## Требования

Перед запуском убедитесь, что в `php.ini` включены следующие расширения:
```ini
extension=openssl
extension=pdo_sqlite
extension=sqlite3
```

## Запуск

```bash
composer install              # установка зависимостей
php migrate.php               # создание таблиц БД + наполнение
php -S localhost:8000 router.php  # запуск сервера
```

Или без seeders:
```bash
php migrate.php --no-seed
```

Открыть в браузере: **http://localhost:8000**



