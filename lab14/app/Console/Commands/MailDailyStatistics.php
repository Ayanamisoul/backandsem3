<?php
// Команда stats:mail считает просмотры и новые комментарии за текущий день и отправляет сводку модераторам.

namespace App\Console\Commands;

use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

class MailDailyStatistics extends Command
{
    protected $signature = 'stats:mail';

    protected $description = 'Отправить модераторам статистику сайта за текущий день';

    public function handle(): int
    {
        // Интервал начинается в полночь и исключает начало следующего дня.
        $start = today();
        $end = $start->copy()->addDay();

        $views = ArticleView::where('created_at', '>=', $start)->where('created_at', '<', $end)->count();
        // Считаем записи, созданные сегодня. Статус публикации комментария в этом счётчике не фильтруем.
        $comments = Comment::where('created_at', '>=', $start)->where('created_at', '<', $end)->count();

        $date = $start->format('d.m.Y');
        $subject = "Статистика сайта за {$date}";
        $body = "Просмотры новостей: {$views}\nНовые комментарии: {$comments}";

        foreach (User::whereRelation('role', 'name', 'moderator')->pluck('email') as $email) {
            Mail::raw($body, fn (Message $message) => $message->to($email)->subject($subject));
        }

        $this->info($body);

        return self::SUCCESS;
    }
}
