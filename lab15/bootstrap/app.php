<?php
// Подключает маршруты, запись просмотров и обработку ошибок API в формате JSON.

use App\Http\Middleware\RecordArticleView;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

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
        // Маршрут карточки ссылается на этот класс по имени article.view.
        $middleware->alias(['article.view' => RecordArticleView::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Для маршрутов API ошибки остаются JSON-ответами, в том числе без заголовка Accept.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
