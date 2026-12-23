<?php
// Определяет файловые диски и пути к закрытым и публичным файлам приложения.

return [

    /*
    |--------------------------------------------------------------------------
    | Файловый диск по умолчанию
    |--------------------------------------------------------------------------
    |
    | Основное файловое хранилище приложения. Поддерживаются локальный диск и
    | облачные хранилища.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Файловые диски
    |--------------------------------------------------------------------------
    |
    | Доступные файловые хранилища приложения. На одном драйвере можно создать
    | несколько дисков с разными настройками.
    |
    | Драйверы: "local", "ftp", "sftp", "s3".
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Символические ссылки
    |--------------------------------------------------------------------------
    |
    | Ссылки, которые создаёт php artisan storage:link. Ключ массива задаёт путь
    | ссылки, значение — каталог, на который она указывает.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
