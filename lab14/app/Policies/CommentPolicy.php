<?php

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

    /**
     * Удаление комментария — только модератор
     */
    public function delete(User $user, Comment $comment): Response
    {
        return Response::denyWithStatus(403, 'Удаление комментариев доступно только модератору');
    }
}
