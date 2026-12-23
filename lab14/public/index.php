<?php
// Вход для HTTP-запросов. Загружает Laravel, передаёт ему запрос и запускает формирование ответа.

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Проверяем, включён ли режим обслуживания.
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Подключаем автозагрузчик Composer.
require __DIR__.'/../vendor/autoload.php';

// Запускаем Laravel и передаём ему HTTP-запрос.
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
