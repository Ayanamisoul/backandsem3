<?php
// Объединяет настройки сторонних сервисов, которые Laravel читает из окружения.

return [

    /*
    |--------------------------------------------------------------------------
    | Внешние сервисы
    |--------------------------------------------------------------------------
    |
    | Стандартное место настроек для внешних сервисов, например Mailgun, Postmark
    | и AWS. Пакеты обращаются к этой конфигурации, а значения для доступа
    | передаются через переменные окружения.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
