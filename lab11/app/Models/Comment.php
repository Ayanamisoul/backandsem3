<?php
// Представляет комментарий, связывает автора со статьёй и приводит статус модерации к логическому типу.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Комментарий связывает текст, конкретную статью и пользователя, который его отправил.
class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        // По этому ключу статья может загрузить все связанные с ней комментарии.
        'article_id',
        // Идентификатор автора берёт контроллер из вошедшего пользователя.
        'user_id',
        'body',
        // Флаг управляет публикацией. Ожидающие записи видны в интерфейсе модерации.
        'confirmed',
    ];

    /**
     * Типы, в которые модель преобразует атрибуты.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'confirmed' => 'boolean',
        ];
    }

    /**
     * Комментарий принадлежит новости
     */
    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    /**
     * Комментарий принадлежит пользователю
     */
    public function user()
    {
        // Связь нужна шаблону, чтобы показать имя автора по user_id.
        return $this->belongsTo(User::class);
    }
}
