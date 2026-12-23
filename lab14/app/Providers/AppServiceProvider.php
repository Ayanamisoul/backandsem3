<?php
// Регистрирует политики статей и комментариев и даёт модератору доступ через Gate::before.

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Policies\ArticlePolicy;
use App\Policies\CommentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Регистрация политик и настройка шлюзов.
     * (в Laravel 12 функции AuthServiceProvider выполняет AppServiceProvider)
     */
    protected $policies = [
        Article::class => ArticlePolicy::class,
        Comment::class => CommentPolicy::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerPolicies();

        // Хук шлюза: проверяется прежде остальных проверок.
        // Модератору доступны любые действия.
        Gate::before(function ($user, $ability) {
            // Для остальных пользователей хук ничего не возвращает, и Laravel переходит к политике.
            if ($user->role?->name === 'moderator') {
                return true;
            }
        });
    }
}
