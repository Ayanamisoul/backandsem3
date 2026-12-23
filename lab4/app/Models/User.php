<?php
// Представляет пользователя. Описывает поля, хеширование пароля и скрываемые из JSON атрибуты.

namespace App\Models;

// Импорт для варианта с обязательным подтверждением email. В текущей модели он отключён.
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Модель User представляет запись таблицы users.
// Authenticatable позволяет Laravel хранить вход в сессии и проверять пароль пользователя.
class User extends Authenticatable
{
    // HasFactory связывает модель с фабрикой тестовых пользователей.
    // Notifiable добавляет отправку уведомлений и доступ к списку полученных записей.
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Атрибуты, которые разрешено заполнять массово.
     *
     * @var list<string>
     */
    // Перечисленные поля можно присвоить одним вызовом create() или fill().
    protected $fillable = [
        // Отображаемое имя пользователя.
        'name',
        // Почтовый адрес пользователя. Таблица users требует его уникальности.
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
            'password' => 'hashed',
        ];
    }
}
