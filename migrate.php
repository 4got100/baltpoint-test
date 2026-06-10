<?php

$databaseDir = __DIR__ . '/database';
$databaseFile = $databaseDir . '/database.sqlite';

@mkdir($databaseDir, 0755, true);
touch($databaseFile);

require_once __DIR__ . '/bootstrap.php';

use Illuminate\Database\Schema\Blueprint;

echo "Запуск миграций..." . PHP_EOL . PHP_EOL;

$schema = $capsule->schema();

// Миграция 1: create_themes_table
if (!$schema->hasTable('themes')) {
    $schema->create('themes', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->timestamps();
    });
    echo "Таблица 'themes' создана" . PHP_EOL;
} else {
    echo "Таблица 'themes' уже существует" . PHP_EOL;
}

// Миграция 2: create_services_table
if (!$schema->hasTable('services')) {
    $schema->create('services', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('content');
        $table->unsignedBigInteger('theme_id');
        $table->foreign('theme_id')->references('id')->on('themes')->onDelete('cascade');
        $table->timestamps();
    });
    echo "Таблица 'services' создана" . PHP_EOL;
} else {
    echo "Таблица 'services' уже существует" . PHP_EOL;
}

echo PHP_EOL . "Миграции выполнены успешно!" . PHP_EOL . PHP_EOL;

// Проверка на повторный запуск seeders
if (isset($argv[1]) && $argv[1] === '--no-seed') {
    exit(0);
}

// Запуск seeders
echo "Запуск seeders..." . PHP_EOL;

if (!$schema->hasTable('themes') || !$schema->hasTable('services')) {
    echo "Таблицы не найдены. Миграции выполнены выше." . PHP_EOL;
    exit(1);
}

require_once __DIR__ . '/database/seeders/DatabaseSeeder.php';

$seeder = new Database\Seeders\DatabaseSeeder();
$seeder->run();

echo "Сидер выполнен успешно!" . PHP_EOL;
