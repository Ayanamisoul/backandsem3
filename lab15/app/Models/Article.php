<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'date',
        'preview_image',
        'full_image',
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

    public function approvedComments(): HasMany
    {
        return $this->comments()->where('confirmed', true);
    }
}