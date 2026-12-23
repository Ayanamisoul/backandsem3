<?php
// Кэширует страницы списка и карточки с одобренными комментариями, удаляя устаревшие данные после изменений.

namespace App\Services;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ArticleCache
{
    private const PAGE_VERSION = 'articles:page-version';

    private const DETAILS_LOCK = 'articles:details-lock';

    public function page(Request $request): LengthAwarePaginator
    {
        $page = Paginator::resolveCurrentPage();
        // Ключ страницы включает версию списка и номер страницы. Результат хранится 10 минут.
        $version = Cache::rememberForever(self::PAGE_VERSION, fn () => Str::uuid()->toString());

        $articles = Cache::remember("articles:index:{$version}:{$page}", now()->addMinutes(10), fn () => Article::query()
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(3, page: $page));

        // Ссылки берут адрес текущего запроса, чтобы один кэш работал с Web и API.
        return $articles->withPath($request->url());
    }

    public function details(Article $article): Article
    {
        $id = $article->getKey();

        // Общий замок защищает от одновременного заполнения и сброса кэша карточки.
        return Cache::lock(self::DETAILS_LOCK, 10)->block(5, fn () => Cache::rememberForever(
            "articles:show:{$id}",
            // В карточку кэшируем только подтверждённые комментарии и нужные поля автора.
            fn () => Article::with('approvedComments.user:id,name')->findOrFail($id),
        ));
    }

    public function forgetPages(): void
    {
        // Смена версии ключей сбрасывает все страницы списка. Старые записи удалятся по истечении срока.
        Cache::forget(self::PAGE_VERSION);
    }

    public function forgetDetails(int $id): void
    {
        Cache::lock(self::DETAILS_LOCK, 10)->block(5, fn () => Cache::forget("articles:show:{$id}"));
    }

    // Редактирование и удаление статьи могут затронуть и список, и карточку.
    public function flush(): void
    {
        Cache::lock(self::DETAILS_LOCK, 10)->block(5, fn () => Cache::flush());
    }
}
