<?php
// Определяет почтовый транспорт, адрес отправителя и параметры SMTP или записи в лог.

return [

    /*
    |--------------------------------------------------------------------------
    | Почтовый транспорт по умолчанию
    |--------------------------------------------------------------------------
    |
    | Laravel отправляет письма через этот транспорт, если при отправке не указан
    | другой. Доступные транспорты задаются в массиве mailers.
    |
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Настройки почтовых транспортов
    |--------------------------------------------------------------------------
    |
    | Параметры каждого почтового транспорта приложения. Можно добавить свои
    | транспорты на поддерживаемых драйверах.
    |
    | Драйверы: "smtp", "sendmail", "mailgun", "ses", "ses-v2", "postmark",
    | "resend", "log", "array", "failover", "roundrobin".
    |
    */

    'mailers' => [

        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'postmark' => [
            'transport' => 'postmark',
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'resend' => [
            'transport' => 'resend',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
            'retry_after' => 60,
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
            'retry_after' => 60,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Адрес отправителя по умолчанию
    |--------------------------------------------------------------------------
    |
    | Общие имя и адрес отправителя для писем приложения. Почтовый класс может
    | явно задать другого отправителя.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

];
