# backandsem3 — лабораторные работы по Laravel (семестр 3)

Репозиторий с лабораторными работами курса серверной веб-разработки (Laravel 12, PHP 8.2).
Каждая лаборатория — отдельная папка `labN`, содержащая полный проект. Лаборатории
кумулятивные: `labN+1` развивается из `labN`.

| Папка | Лаборатория | Что сделано |
|-------|-------------|-------------|
| `lab1` | ЛР1 | Маршрутизатор и шаблонизатор Blade: layout, страницы «Главная», «О нас», «Контакты» |
| `lab2` | ЛР2 | Контроллер `MainController`: главная из JSON-файла, галерея с `full_image` |
| `lab3` | ЛР3 | Форма регистрации с CSRF, `AuthController` (create/registration), валидация, JSON-ответ |
| `lab4` | ЛР4 | Модель `Article`, миграция, фабрика (faker), seeder, список новостей из БД |
| `lab5` | ЛР5 | Пагинация и полный CRUD новостей с валидацией |
| `lab6` | ЛР6 | Регистрация/вход/выход через Sanctum-токены, защита `auth:sanctum` |
| `lab7` | ЛР7 | Роли модератор/читатель, шлюз (`Gate::before`), политики статей и комментариев |
| `lab8` | ЛР8 | Письмо модератору о новой статье (SMTP mail.ru, Mailable) |
| `lab9` | ЛР9 | Модерация комментариев: поле `confirmed`, интерфейс «принять/отклонить» |
| `lab10` | ЛР10 | Очередь: `VeryLongJob` на database-драйвере отправляет письмо |
| `lab11` | ЛР11 | Пуш-уведомления: событие `NewArticleEvent`, Pusher + Laravel Echo + Vue |

## Как запустить любую лабораторию

```bash
cd labN
composer install
cp .env.example .env          # для простоты можно использовать sqlite
php artisan key:generate
touch database/database.sqlite   # если DB_CONNECTION=sqlite
php artisan migrate --seed
php artisan serve
```

Открыть `http://127.0.0.1:8000`.

### Тестовые пользователи (lab7 и далее)

| Роль | Email | Пароль |
|------|-------|--------|
| Модератор | `moderator@example.com` | `password` |
| Читатель | `reader@example.com` | `password` |

### Что настроить руками

- **lab8, lab10** — в `.env` вписать `MAIL_USERNAME` (свой ящик mail.ru) и
  `MAIL_PASSWORD` («пароль для доверенных приложений» из настроек ящика).
  Для проверки без реальной почты: `MAIL_MAILER=log` — письмо пишется в
  `storage/logs/laravel.log`.
- **lab11** — в `.env` вписать ключи Pusher (`PUSHER_APP_ID/KEY/SECRET`,
  `VITE_PUSHER_APP_KEY`, кластер `eu`) и пересобрать фронт `npm run build`.
  Для офлайн-проверки: `BROADCAST_CONNECTION=log` — событие пишется в лог.
- **lab10, lab11** — очередь: `php artisan queue:work` (письмо и broadcast
  уходят через очередь).
