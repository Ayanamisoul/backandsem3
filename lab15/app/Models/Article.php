<?php
// Представляет статью и её связи. approvedComments() выбирает комментарии с подтверждённой модерацией.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Одна модель Article соответствует одной записи в таблице articles.
class Article extends Model
{
    use HasFactory;

    // Список разрешает передавать эти поля в create() и update() одним массивом.
    protected $fillable = [
        'name',
        'date',
        // Имя файла для списка новостей. Шаблон добавляет путь к каталогу public/images.
        'preview_image',
        // Имя полноразмерного изображения для карточки статьи.
        'full_image',
        // Краткое описание используется в списке. В desc хранится полный текст.
        'shortDesc',
        'desc',
    ];

    /**
     * Комментарии к новости
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Обычная связь comments нужна для всех записей. Публичная карточка загружает одобренные.
    public function approvedComments(): HasMany
    {
        return $this->comments()->where('confirmed', true);
    }
}