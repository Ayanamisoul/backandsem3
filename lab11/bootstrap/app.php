<?php
// Подключает веб, API, консольные команды и правила доступа к каналам вещания.

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Базовый путь указывает на корень этой лабораторной. От него Laravel находит файлы приложения.
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // Веб-маршруты используют сессию, cookie и защиту форм от CSRF.
        web: __DIR__.'/../routes/web.php',
        // Этот файл Laravel регистрирует с префиксом /api.
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        // Служебный маршрут проверки, что приложение загрузилось.
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
