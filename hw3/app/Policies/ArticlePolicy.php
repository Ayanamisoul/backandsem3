<?php
// Проверяет право создавать, редактировать и удалять статьи. Модератор получает доступ через Gate.

namespace App\Policies;

use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\Response;

// Политика применяется на сервере к изменению статей. Разрешение модератора задаёт Gate::before.
class ArticlePolicy
{
    /**
     * Создание новости — только модератор
     * (модератор проходит через хук шлюза Gate::before)
     */
    public function create(User $user): Response
    {
        return Response::denyWithStatus(403, 'Создание новостей доступно только модератору');
    }

    /**
     * Обновление новости — только модератор
     */
    // Политика применяется и к прямому запросу. Скрытие кнопки в Blade само по себе прав не меняет.
    public function update(User $user, Article $article): Response
    {
        return Response::denyWithStatus(403, 'Редактирование новостей доступно только модератору');
    }

    /**
     * Удаление новости — только модератор
     */
    public function delete(User $user, Article $article): Response
    {
        return Response::denyWithStatus(403, 'Удаление новостей доступно только модератору');
    }
}
