<?php

namespace App\Jobs;

use App\Mail\NewArticleMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Article $article) {}

    public function handle(): void
    {
        foreach (User::whereRelation('role', 'name', 'moderator')->pluck('email') as $email) {
            Mail::to($email)->send(new NewArticleMail($this->article));
        }
    }
}
