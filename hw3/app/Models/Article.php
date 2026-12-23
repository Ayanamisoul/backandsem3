<?php
// Представляет статью, перечисляет записываемые поля и связывает её с комментариями.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}