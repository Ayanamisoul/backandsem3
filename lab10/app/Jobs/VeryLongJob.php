<?php

namespace App\Jobs;

use App\Mail\NewArticleMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Количество попыток выполнения задания
     */
    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(public $article)
    {
        //
    }

    /**
     * Отправка письма о добавлении новой статьи (перенесено из контроллера).
     */
    public function handle(): void
    {
        Mail::to(env('MAIL_FROM_ADDRESS'))->send(new NewArticleMail($this->article));
    }
}
