<?php
// Записывает URL только после успешного GET карточки статьи.

namespace App\Http\Middleware;

use App\Models\ArticleView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordArticleView
{
    public function handle(Request $request, Closure $next): Response
    {
        // Сначала получаем ответ. В статистику входят только успешные GET карточки.
        $response = $next($request);

        if ($request->isMethod('GET') && $response->isSuccessful()) {
            ArticleView::create(['url' => $request->url()]);
        }

        return $response;
    }
}
