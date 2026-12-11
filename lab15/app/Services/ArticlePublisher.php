<?php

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
        $article = DB::transaction(function () use ($attributes, $author): Article {
            $article = Article::create($attributes);

            User::whereRelation('role', 'name', 'reader')
                ->whereKeyNot($author->getKey())
                ->chunkById(100, function ($readers) use ($article): void {
                    Notification::send($readers, new NewArticleNotification($article));
                });

            return $article;
        });

        $this->cache->forgetPages();
        VeryLongJob::dispatch($article);
        NewArticleEvent::dispatch($article);

        return $article;
    }
}
