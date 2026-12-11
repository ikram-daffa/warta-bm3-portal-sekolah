<?php

// Vercel Serverless Entrypoint for Warta BM3 (Laravel 13 + vercel-php@0.9.0)
// Locally on XAMPP, public/index.php is used directly with MySQL (db_portal_bm3).

$tmpStorage = '/tmp/storage';
$directories = [
    $tmpStorage.'/app/public',
    $tmpStorage.'/framework/cache/data',
    $tmpStorage.'/framework/sessions',
    $tmpStorage.'/framework/views',
    $tmpStorage.'/logs',
];

foreach ($directories as $directory) {
    if (! is_dir($directory)) {
        mkdir($directory, 0777, true);
    }
}

$_ENV['APP_STORAGE'] = $tmpStorage;
$_SERVER['APP_STORAGE'] = $tmpStorage;
putenv("APP_STORAGE={$tmpStorage}");

if (empty($_ENV['DB_URL']) && (empty($_ENV['DB_HOST']) || $_ENV['DB_HOST'] === '127.0.0.1')) {
    $bundledSqlite = __DIR__.'/../database/demo.sqlite';
    $runtimeSqlite = '/tmp/database.sqlite';

    if (! file_exists($runtimeSqlite) && file_exists($bundledSqlite)) {
        copy($bundledSqlite, $runtimeSqlite);
        chmod($runtimeSqlite, 0666);
    }

    $_ENV['DB_CONNECTION'] = 'sqlite';
    $_SERVER['DB_CONNECTION'] = 'sqlite';
    putenv('DB_CONNECTION=sqlite');

    $_ENV['DB_DATABASE'] = $runtimeSqlite;
    $_SERVER['DB_DATABASE'] = $runtimeSqlite;
    putenv("DB_DATABASE={$runtimeSqlite}");
}

require __DIR__.'/../public/index.php';
