<?php
// Регистрирует консольные команды и запускает stats:mail по расписанию каждую минуту.

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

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

// Каждую минуту планировщик пробует запустить команду за текущий день без перекрывающихся запусков.
Schedule::command('stats:mail')->everyMinute()->withoutOverlapping();
