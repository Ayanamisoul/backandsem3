<?php
// Разрешает читателю редактировать и удалять свои комментарии. Модератор получает доступ через Gate.

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    /**
     * Модерация комментариев — только модератор
     * (модератор проходит через хук шлюза Gate::before)
     */
    public function moderate(User $user): Response
    {
        return Response::denyWithStatus(403, 'Модерация комментариев доступна только модератору');
    }

    // Для читателя проверяем принадлежность записи. Модератор проходит через Gate::before.
    public function update(User $user, Comment $comment): Response
    {
        return $user->id === $comment->user_id
            ? Response::allow()
            : Response::denyWithStatus(403, 'Редактировать комментарий могут его автор и модератор');
    }

    public function delete(User $user, Comment $comment): Response
    {
        return $user->id === $comment->user_id
            ? Response::allow()
            : Response::denyWithStatus(403, 'Удалить комментарий могут его автор и модератор');
    }
}
