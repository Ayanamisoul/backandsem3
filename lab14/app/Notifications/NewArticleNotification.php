<?php
// Готовит уведомление для таблицы notifications с идентификатором статьи и заголовком.

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Notifications\Notification;

class NewArticleNotification extends Notification
{
    public function __construct(private Article $article) {}

    public function via(object $notifiable): array
    {
        // Храним уведомление в БД, чтобы читатель увидел его при следующем входе.
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'article_id' => $this->article->id,
            'name' => $this->article->name,
        ];
    }
}
