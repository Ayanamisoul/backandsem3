<?php
// Выполняет публикацию для сайта и API. Записывает статью и уведомления, сбрасывает кэш и запускает очередь и вещание.

namespace App\Services;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class ArticlePublisher
{
    public function __construct(private ArticleCache $cache) {}

    public function publish(array $attributes, User $author): Article
    {
        // Веб-контроллер и API используют одну публикацию, включая запись уведомлений.
        $article = DB::transaction(function () use ($attributes, $author): Article {
            $article = Article::create($attributes);

            User::whereRelation('role', 'name', 'reader')
                ->whereKeyNot($author->getKey())
                // Читаем получателей порциями, чтобы не загружать всех читателей сразу.
                ->chunkById(100, function ($readers) use ($article): void {
                    Notification::send($readers, new NewArticleNotification($article));
                });

            return $article;
        });

        // Сбрасываем список и запускаем очередь и вещание после фиксации данных.
        $this->cache->forgetPages();
        VeryLongJob::dispatch($article);
        NewArticleEvent::dispatch($article);

        return $article;
    }
}
