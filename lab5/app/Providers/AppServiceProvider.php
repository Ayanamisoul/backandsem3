<?php
// Точка регистрации сервисов Laravel и их настройки при запуске приложения.

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Регистрация сервисов приложения.
     */
    public function register(): void
    {
        //
    }

    /**
     * Инициализация сервисов приложения.
     */
    public function boot(): void
    {
        //
    }
}
