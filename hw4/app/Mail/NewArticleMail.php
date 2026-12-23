<?php
// Готовит письмо модератору о публикации статьи. Выбирает тему и передаёт статью в шаблон.

namespace App\Mail;

use App\Models\Article;
use Illuminate\Mail\Mailable;

class NewArticleMail extends Mailable
{
    public function __construct(public Article $article) {}

    public function build(): self
    {
        // Класс формирует письмо. Способ доставки задаёт почтовый драйвер.
        return $this->subject('Новая статья: '.$this->article->name)
            ->view('mail.new-article');
    }
}
