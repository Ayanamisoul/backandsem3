<?php
// Загружает список статей из базы и передаёт выбранную статью в шаблон карточки.

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    /**
     * Отображение списка новостей из БД
     */
    // Метод вызывается при открытии списка /articles и передаёт результат выборки в Blade.
    public function index()
    {
        // Сортируем по дате новости. Порядок задаётся в запросе к БД.
        $articles = Article::orderBy('date', 'desc')->get();

        return view('articles.index', ['articles' => $articles]);
    }

    // Laravel загружает статью по ID из маршрута и возвращает 404, если записи нет.
    public function show(Article $article)
    {
        return view('articles.show', ['article' => $article]);
    }
}
