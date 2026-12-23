<?php
// Находит уведомление у вошедшего пользователя, отмечает его прочитанным и открывает статью.

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __invoke(Request $request, string $notification): RedirectResponse
    {
        // Ищем уведомление среди записей вошедшего пользователя, поэтому чужой ID не откроет запись.
        $notification = $request->user()->notifications()->findOrFail($notification);
        $article = Article::find($notification->data['article_id']);
        // Сохраняем read_at до перехода, чтобы счётчик непрочитанных сразу уменьшился.
        $notification->markAsRead();

        if ($article === null) {
            return redirect()->route('articles.index')->with('status', 'Эта статья была удалена.');
        }

        return redirect()->route('articles.show', $article);
    }
}
