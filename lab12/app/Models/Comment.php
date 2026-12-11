<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id',
        'user_id',
        'body',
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
        return $this->belongsTo(User::class);
    }
}
