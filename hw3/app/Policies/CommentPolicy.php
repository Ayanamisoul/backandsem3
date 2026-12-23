<?php
// Проверяет редактирование, удаление и модерацию комментариев. В ЛР7 эти действия доступны модератору.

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

    public function update(User $user, Comment $comment): Response
    {
        return Response::denyWithStatus(403, 'Редактирование комментариев доступно только модератору');
    }

    public function delete(User $user, Comment $comment): Response
    {
        return Response::denyWithStatus(403, 'Удаление комментариев доступно только модератору');
    }
}
