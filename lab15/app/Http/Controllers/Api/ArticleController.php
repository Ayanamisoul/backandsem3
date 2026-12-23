<?php
// Возвращает JSON для списка, карточки и операций CRUD, используя общий кэш и сервис публикации.

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveArticleRequest;
use App\Models\Article;
use App\Services\ArticleCache;
use App\Services\ArticlePublisher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ArticleController extends Controller
{
    public function __construct(private ArticleCache $cache) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->cache->page($request));
    }

    public function show(Article $article): JsonResponse
    {
        return response()->json($this->cache->details($article));
    }

    public function store(SaveArticleRequest $request, ArticlePublisher $publisher): JsonResponse
    {
        $article = $publisher->publish($request->validated(), $request->user());

        // После создания Location указывает, где клиент может получить новую статью.
        return response()->json($article, 201)->header('Location', route('api.articles.show', $article));
    }

    public function update(SaveArticleRequest $request, Article $article): JsonResponse
    {
        $article->update($request->validated());
        $this->cache->flush();

        return response()->json($article);
    }

    public function destroy(Article $article): Response
    {
        $this->authorize('delete', $article);
        $article->delete();
        $this->cache->flush();

        // При успешном удалении отдаём статус 204 с пустым телом ответа.
        return response()->noContent();
    }
}
