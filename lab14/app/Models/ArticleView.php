<?php
// Представляет запись о просмотре статьи с URL и временными отметками.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleView extends Model
{
    protected $fillable = ['url'];
}
