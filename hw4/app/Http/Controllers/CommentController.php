<?php
// Записывает комментарии, показывает личный список и применяет политику автора при изменении или удалении.

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Добавление комментария к новости (доступно читателю)
     */
    public function store(Request $request, Article $article)
    {
        $validated = $this->validateComment($request);

        // Связь подставляет article_id, а идентификатор автора берём из текущего запроса.
        $article->comments()->create([
            'user_id' => $request->user()->id,
            'body'    => $validated['body'],
        ]);

        return redirect()->route('articles.show', $article->id);
    }

    public function mine(Request $request)
    {
        // Связь пользователя выбирает его комментарии ко всем статьям.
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

        $comment->update($this->validateComment($request));

        return redirect()->route('articles.show', $comment->article_id)->with('status', 'Комментарий изменён.');
    }

    public function destroy(Request $request, Comment $comment)
    {
        $this->authorize('delete', $comment);

        $articleId = $comment->article_id;
        $comment->delete();

        return $request->input('from') === 'mine'
            ? redirect()->route('comments.mine')->with('status', 'Комментарий удалён.')
            : redirect()->route('articles.show', $articleId)->with('status', 'Комментарий удалён.');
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
