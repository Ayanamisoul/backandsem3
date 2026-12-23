<!-- Объясняет, как запустить воркер и проверить письмо из очереди. -->
# ЛР10 — Очередь заданий

Migration. Controller. Queue. Job.

## Что реализовано

- **Таблица заданий**: в Laravel 12 миграция `jobs` входит в дефолтный набор
  (`0001_01_01_000002_create_jobs_table.php`), отдельный `queue:table` не нужен.
- **Драйвер очереди**: `QUEUE_CONNECTION=database` в `.env` / `.env.example`.
- **Задание**: `php artisan make:job VeryLongJob` — в `handle()` перенесена
  отправка письма о новой статье (`Mail::to(...)->send(new NewArticleMail(...))`
  из ЛР8). Трейт `Queueable` сериализует модель, поэтому задание получает статью из БД при выполнении.
- **Контроллер**: в `ArticleController::store()` после сохранения статьи —
  `VeryLongJob::dispatch($article)` вместо прямого `Mail::send()`.
- **Воркер**: `php artisan queue:work`.

## Как проверить

```bash
composer install && cp .env.example .env
php artisan key:generate && touch database/database.sqlite
php artisan migrate --seed
php artisan serve            # терминал 1
php artisan queue:work       # терминал 2
```

Создать статью модератором: запись появится в таблице `jobs`, после
обработки воркером — исчезнет, письмо будет отправлено (при
`MAIL_MAILER=log` — в `storage/logs/laravel.log`).
