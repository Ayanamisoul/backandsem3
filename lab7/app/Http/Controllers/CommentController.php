<?php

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
        $validated = $request->validate([
            'body' => 'required|string|min:2|max:2000',
        ], [
            'body.required' => 'Комментарий не может быть пустым',
            'body.min'      => 'Комментарий должен содержать минимум 2 символа',
        ]);

        $article->comments()->create([
            'user_id' => $request->user()->id,
            'body'    => $validated['body'],
        ]);

        return redirect()->route('articles.show', $article->id);
    }

    /**
     * Удаление комментария (только модератор)
     */
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $articleId = $comment->article_id;
        $comment->delete();

        return redirect()->route('articles.show', $articleId);
    }
}
