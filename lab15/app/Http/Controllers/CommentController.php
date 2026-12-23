<?php
// Обрабатывает модерацию и действия автора. После изменения публичных данных сбрасывает кэш карточки статьи.

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Services\ArticleCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(private ArticleCache $cache) {}

    /**
     * Список комментариев, ожидающих модерации (только модератор)
     */
    public function index()
    {
        $this->authorize('moderate', Comment::class);

        // Сразу загружаем автора и статью для списка, чтобы шаблон не запрашивал их для каждой записи.
        $comments = Comment::with(['user', 'article'])
            ->where('confirmed', false)
            ->latest()
            ->get();

        return view('comments.index', ['comments' => $comments]);
    }

    /**
     * Добавление комментария к новости (доступно читателю).
     * Комментарий отправляется на модерацию.
     */
    public function store(Request $request, Article $article)
    {
        $validated = $this->validateComment($request);

        // Связь подставляет article_id, а идентификатор автора берём из текущего запроса.
        $article->comments()->create([
            'user_id'   => $request->user()->id,
            'body'      => $validated['body'],
            'confirmed' => false,
        ]);

        return redirect()
            ->route('articles.show', $article->id)
            ->with('status', 'Ваш комментарий отправлен на модерацию');
    }

    /**
     * Принять комментарий (модератор)
     */
    public function accept(Request $request, Comment $comment)
    {
        $this->authorize('moderate', Comment::class);

        $approved = $this->pendingVersion($request, $comment)?->update(['confirmed' => true]);

        if (!$approved) {
            return redirect()->route('comments.index')->with('status', 'Комментарий уже изменён или обработан.');
        }
        $this->cache->forgetDetails($comment->article_id);

        return redirect()->route('comments.index');
    }

    /**
     * Отклонить комментарий — комментарий удаляется (модератор)
     */
    public function reject(Request $request, Comment $comment)
    {
        $this->authorize('moderate', Comment::class);

        if (!$this->pendingVersion($request, $comment)?->delete()) {
            return redirect()->route('comments.index')->with('status', 'Комментарий уже изменён или обработан.');
        }
        $this->cache->forgetDetails($comment->article_id);

        return redirect()->route('comments.index');
    }

    public function mine(Request $request)
    {
        // Личный список включает и опубликованные записи, и ожидающие модерации.
        $comments = $request->user()->comments()->with('article')->latest('id')->paginate(10);

        return view('comments.mine', ['comments' => $comments]);
    }

    // Laravel находит комментарий по параметру маршрута, затем политика проверяет право.
    public function edit(Comment $comment)
    {
        $this->authorize('update', $comment);

        return view('comments.edit', ['comment' => $comment->load('article')]);
    }

    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);
        $validated = $this->validateComment($request);

        $redirect = redirect()->route('articles.show', $comment->article_id);
        // Повторное сохранение того же текста оставляет прежний статус модерации.
        if ($comment->body === $validated['body']) {
            return $redirect->with('status', 'Текст комментария остался прежним.');
        }

        // Сохраняем новый текст и статус модерации одним запросом.
        $updated = Comment::whereKey($comment->id)->update([
            'body' => $validated['body'],
            'confirmed' => false,
        ]);
        abort_if($updated === 0, 404);
        $this->cache->forgetDetails($comment->article_id);

        return $redirect->with('status', 'Изменённый комментарий отправлен на модерацию.');
    }

    // Удаление проверяет право на конкретный комментарий и возвращает в нужный список.
    public function destroy(Request $request, Comment $comment)
    {
        $this->authorize('delete', $comment);

        $articleId = $comment->article_id;
        $comment->delete();
        $this->cache->forgetDetails($comment->article_id);

        return $request->input('from') === 'mine'
            ? redirect()->route('comments.mine')->with('status', 'Комментарий удалён.')
            : redirect()->route('articles.show', $articleId)->with('status', 'Комментарий удалён.');
    }

    private function pendingVersion(Request $request, Comment $comment): ?Builder
    {
        // Хеш связывает решение модератора с текстом, который он видел в форме.
        $revision = hash('sha256', $comment->body);
        if ($request->input('revision', $revision) !== $revision) {
            return null;
        }

        // Проверяем статус и текст в запросе записи, чтобы решение не затронуло уже изменённую версию.
        return Comment::whereKey($comment->id)
            ->where('confirmed', false)
            ->where('body', $comment->body);
    }

    // Создание и редактирование используют одинаковые требования к тексту.
    private function validateComment(Request $request): array
    {
        return $request->validate([
            'body' => 'required|string|min:2|max:2000',
        ], [
            'body.required' => 'Комментарий не может быть пустым',
            'body.min' => 'Комментарий должен содержать минимум 2 символа',
        ]);
    }
}
