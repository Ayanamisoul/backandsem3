<?php
// Выполняет CRUD статей через кэш. Публикация уведомляет читателей и запускает письмо и вещание.

namespace App\Http\Controllers;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use App\Services\ArticleCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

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
    public function store(Request $request)
    {
        $this->authorize('create', Article::class);

        $validated = $request->validate([
            'name'          => 'required|string|min:2|max:255',
            'date'          => 'required|date',
            'preview_image' => 'nullable|string|max:255',
            'full_image'    => 'nullable|string|max:255',
            'shortDesc'     => 'required|string|max:200',
            'desc'          => 'required|string',
        ], [
            'name.required'      => 'Поле "Заголовок" обязательно для заполнения',
            'name.min'           => 'Поле "Заголовок" должно содержать минимум 2 символа',
            'date.required'      => 'Поле "Дата" обязательно для заполнения',
            'shortDesc.required' => 'Поле "Краткое описание" обязательно для заполнения',
            'desc.required'      => 'Поле "Полное описание" обязательно для заполнения',
        ]);

        $authorId = $request->user()->getKey();
        // Статья и её уведомления сохраняются вместе. При ошибке записи транзакция откатит оба изменения.
        $article = DB::transaction(function () use ($validated, $authorId): Article {
            $article = Article::create($validated);

            User::whereRelation('role', 'name', 'reader')
                ->whereKeyNot($authorId)
                ->chunkById(100, function ($readers) use ($article): void {
                    Notification::send($readers, new NewArticleNotification($article));
                });

            return $article;
        });
        $this->cache->forgetPages();

        // Отправка письма о новой статье через очередь заданий (ЛР10)
        // Задача и вещание запускаются после завершения транзакции.
        VeryLongJob::dispatch($article);

        // Пуш-уведомление пользователей сайта о новой статье (ЛР11)
        NewArticleEvent::dispatch($article);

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
    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);

        $validated = $request->validate([
            'name'          => 'required|string|min:2|max:255',
            'date'          => 'required|date',
            'preview_image' => 'nullable|string|max:255',
            'full_image'    => 'nullable|string|max:255',
            'shortDesc'     => 'required|string|max:200',
            'desc'          => 'required|string',
        ], [
            'name.required'      => 'Поле "Заголовок" обязательно для заполнения',
            'name.min'           => 'Поле "Заголовок" должно содержать минимум 2 символа',
            'date.required'      => 'Поле "Дата" обязательно для заполнения',
            'shortDesc.required' => 'Поле "Краткое описание" обязательно для заполнения',
            'desc.required'      => 'Поле "Полное описание" обязательно для заполнения',
        ]);

        $article->update($validated);
        $this->cache->flush();

        return redirect()->route('articles.show', $article->id);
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
