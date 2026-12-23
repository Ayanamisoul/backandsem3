<?php
// Читает articles.json для главной страницы и выбирает запись по индексу для галереи.

namespace App\Http\Controllers;

class MainController extends Controller
{
    /**
     * Главная страница: получает данные из articles.json и отправляет на главную страницу
     */
    public function index()
    {
        // public_path() строит путь от каталога public. Второй аргумент json_decode даёт массив.
        $json = file_get_contents(public_path('articles.json'));
        $articles = json_decode($json, true);

        return view('home', ['articles' => $articles]);
    }

    /**
     * Страница galery: отображает full_image выбранной статьи
     */
    public function gallery($id)
    {
        $json = file_get_contents(public_path('articles.json'));
        $articles = json_decode($json, true);

        // В этой галерее параметр маршрута — индекс записи в JSON.
        if (!isset($articles[$id])) {
            abort(404);
        }

        // Передаём шаблону только выбранную запись. В ней есть имя файла полного изображения.
        return view('gallery', ['article' => $articles[$id]]);
    }
}