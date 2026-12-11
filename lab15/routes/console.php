<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Каждую минуту планировщик пробует запустить команду за текущий день без перекрывающихся запусков.
Schedule::command('stats:mail')->everyMinute()->withoutOverlapping();
