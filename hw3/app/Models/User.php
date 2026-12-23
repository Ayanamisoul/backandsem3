<?php
// Представляет пользователя, связывает его с ролью и комментариями и подключает токены Sanctum.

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
        // Отображаемое имя, которое видно у автора комментария.
        'name',
        // Адрес, по которому контроллер находит пользователя при входе.
        'email',
        // При сохранении приводится к хешу. Настройка находится в casts().
        'password',
        // Связь с таблицей roles. При регистрации сервер назначает роль читателя.
        'role_id',
    ];

    /**
     * Роль пользователя (модератор, читатель)
     */
    public function role()
    {
        // Eloquent берёт role_id этой записи и загружает соответствующую роль.
        return $this->belongsTo(Role::class);
    }

    /**
     * Комментарии пользователя
     */
    public function comments()
    {
        // Поиск идёт по user_id в comments, поэтому можно выбрать все комментарии пользователя.
        return $this->hasMany(Comment::class);
    }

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
