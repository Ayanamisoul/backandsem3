# ЛР8 — Рассылка письма модератору при добавлении статьи

Migration. Blade. Controller. Mail. Env. Config. SMTP.

## Что реализовано

- **Окружение** (`.env.example`):

  ```
  MAIL_MAILER=smtp
  MAIL_HOST=smtp.mail.ru
  MAIL_PORT=465
  MAIL_USERNAME=            # свой ящик mail.ru
  MAIL_PASSWORD=            # «пароль для доверенных приложений» из настроек ящика
  MAIL_ENCRYPTION=ssl
  MAIL_FROM_ADDRESS=test@mospolytech.ru
  MAIL_FROM_NAME="${APP_NAME}"
  ```

- **Отправитель**: `php artisan make:mail NewArticleMail`. В конструктор
  передаётся экземпляр статьи (`public Article $article`), тема письма —
  «Новая статья: {name}» (`envelope()`), содержимое — `build()`/`content()`
  через blade-шаблон `resources/views/mail/new-article.blade.php`.
- **Отправка**: в `ArticleController::store()` после сохранения статьи в БД
  вызывается `Mail::to(env('MAIL_FROM_ADDRESS'))->send(new NewArticleMail($article))`.

## Как проверить

```bash
composer install && cp .env.example .env
php artisan key:generate && touch database/database.sqlite
php artisan migrate --seed && php artisan serve
```

- Без реальной почты: в `.env` поставить `MAIL_MAILER=log` — создать статью
  модератором и найти письмо в `storage/logs/laravel.log` (To, Subject,
  отрендеренный шаблон).
- С реальной почтой: вписать `MAIL_USERNAME`/`MAIL_PASSWORD` (пароль для
  доверенных приложений mail.ru) и отправить письмо на свою почту.
