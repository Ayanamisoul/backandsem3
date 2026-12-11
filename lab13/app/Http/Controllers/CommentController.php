<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Services\ArticleCache;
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
        $validated = $request->validate([
            'body' => 'required|string|min:2|max:2000',
        ], [
            'body.required' => 'Комментарий не может быть пустым',
            'body.min'      => 'Комментарий должен содержать минимум 2 символа',
        ]);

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
    public function accept(Comment $comment)
    {
        $this->authorize('moderate', Comment::class);

        $comment->update(['confirmed' => true]);
        $this->cache->forgetDetails($comment->article_id);

        return redirect()->route('comments.index');
    }

    /**
     * Отклонить комментарий — комментарий удаляется (модератор)
     */
    public function reject(Comment $comment)
    {
        $this->authorize('moderate', Comment::class);

        $comment->delete();
        $this->cache->forgetDetails($comment->article_id);

        return redirect()->route('comments.index');
    }

    /**
     * Удаление комментария (только модератор)
     */
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $articleId = $comment->article_id;
        $comment->delete();
        $this->cache->forgetDetails($comment->article_id);

        return redirect()->route('articles.show', $articleId);
    }
}
