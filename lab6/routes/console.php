<?php
// Регистрирует команды inspire и key:ensure. Вторая создаёт ключ только при первом запуске.

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('key:ensure', function (): int {
    // Повторная настройка использует текущий ключ для сохранённых сессий.
    if (filled(config('app.key'))) {
        return 0;
    }

    return $this->call('key:generate');
})->purpose('Создать ключ приложения при первом запуске');
