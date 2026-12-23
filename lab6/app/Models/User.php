<?php
// Представляет пользователя, хеширует пароль и подключает персональные токены Sanctum.

namespace App\Models;

// Импорт для варианта с обязательным подтверждением email. В текущей модели он отключён.
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// Модель User представляет запись таблицы users.
// Authenticatable позволяет Laravel хранить вход в сессии и проверять пароль пользователя.
class User extends Authenticatable
{
    // HasFactory связывает модель с фабрикой тестовых пользователей.
    // Notifiable добавляет отправку уведомлений и доступ к списку полученных записей.
    // HasApiTokens добавляет методы выдачи и отзыва токенов Sanctum.
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Атрибуты, которые разрешено заполнять массово.
     *
     * @var list<string>
     */
    // Перечисленные поля можно присвоить одним вызовом create() или fill().
    protected $fillable = [
        // Отображаемое имя пользователя.
        'name',
        // Адрес, по которому контроллер находит пользователя при входе.
        'email',
        // При сохранении приводится к хешу. Настройка находится в casts().
        'password',
    ];

    /**
     * Атрибуты, скрываемые при сериализации модели.
     *
     * @var list<string>
     */
    // Настройка действует при превращении модели в массив или JSON. Поля остаются в БД.
    protected $hidden = [
        'password',
        // Служебное значение Laravel для функции «Запомнить меня». Его тоже скрываем из JSON.
        'remember_token',
    ];

    /**
     * Типы, в которые модель преобразует атрибуты.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Преобразуем сохранённую дату подтверждения email в объект даты.
            'email_verified_at' => 'datetime',
            // Приведение hashed хеширует пароль при присвоении модели.
            'password' => 'hashed',
        ];
    }
}
