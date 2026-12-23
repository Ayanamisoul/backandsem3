<?php
// Обрабатывает веб-страницы и формы статей, используя общие с API сервисы публикации и кэширования.

namespace App\Http\Controllers;

use App\Http\Requests\SaveArticleRequest;
use App\Models\Article;
use App\Services\ArticleCache;
use App\Services\ArticlePublisher;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct(private ArticleCache $cache) {}

    /**
     * Список новостей из БД с пагинацией
     */
    // Метод вызывается при открытии списка /articles и передаёт результат выборки в Blade.
    public function index(Request $request)
    {
        $articles = $this->cache->page($request);

        return view('articles.index', ['articles' => $articles]);
    }

    /**
     * Форма создания новой новости
     */
    public function create()
    {
        $this->authorize('create', Article::class);

        return view('articles.create');
    }

    /**
     * Сохранение новой новости с предварительной валидацией
     */
    public function store(SaveArticleRequest $request, ArticlePublisher $publisher)
    {
        $publisher->publish($request->validated(), $request->user());

        return redirect()->route('articles.index');
    }

    /**
     * Страница одной новости
     */
    public function show(Article $article)
    {
        return view('articles.show', ['article' => $this->cache->details($article)]);
    }

    /**
     * Форма редактирования новости
     */
    public function edit(Article $article)
    {
        $this->authorize('update', $article);

        return view('articles.edit', ['article' => $article]);
    }

    /**
     * Обновление новости с предварительной валидацией
     */
    public function update(SaveArticleRequest $request, Article $article)
    {
        $article->update($request->validated());
        $this->cache->flush();

        return redirect()->route('articles.show', $article);
    }

    /**
     * Удаление новости
     */
    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        $article->delete();
        $this->cache->flush();

        return redirect()->route('articles.index');
    }
}
