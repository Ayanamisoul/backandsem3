<?php

namespace App\Events;

use App\Models\Article;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewArticleEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Создать событие публикации статьи.
     */
    public function __construct(public Article $article)
    {
        //
    }

    /**
     * Канал вещания события
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('test'),
        ];
    }

    /**
     * Данные, передаваемые в пуш-уведомлении
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'article' => $this->article->only(['id', 'name']),
        ];
    }
}
