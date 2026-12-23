<!-- Объясняет настройку Pusher, сборку Vue и проверку баннера о новой статье. -->
# ЛР11 — Онлайн-оповещение о новой статье (Pusher + Laravel Echo + Vue)

Event. ShouldBroadcast. Pusher. Laravel Echo. Vue. Vite.

## Что реализовано

- **Событие**: `php artisan make:event NewArticleEvent`. Класс реализует
  интерфейс `ShouldBroadcast`, в конструктор передаётся статья.
  - `broadcastOn()` — публичный канал `new Channel('test')`;
  - `broadcastWith()` — данные для пуш-уведомления:
    `['article' => ['id' => ..., 'name' => ...]]`.
- **Вызов**: в `ArticleController::store()` после сохранения статьи —
  `NewArticleEvent::dispatch($article)`.
- **Окружение**: `composer require pusher/pusher-php-server`,
  `php artisan install:broadcasting --pusher` (регистрирует
  `routes/channels.php`), `BROADCAST_CONNECTION=pusher`, ключи
  `PUSHER_APP_ID/KEY/SECRET`, `PUSHER_APP_CLUSTER=eu` (и `VITE_PUSHER_*`)
  — из личного кабинета pusher.com.
- **Клиент**: `npm install --save-dev laravel-echo pusher-js`,
  `npm install vue @vitejs/plugin-vue`, vue-плагин в `vite.config.js`.
  В `resources/js/echo.js` клиент Echo подключается, когда задан ключ Pusher.
- **Vue-компонент** `resources/js/components/App.vue`: слушатель
  `window.Echo?.channel('test').listen('NewArticleEvent', ...)`, полученные
  данные (`payload.article`) выводятся всплывающим баннером «Добавлена новая
  статья {name}» со ссылкой на страницу новости. Компонент монтируется в
  `<div id="app"></div>` (layout, `app.js` — `createApp(App).mount('#app')`),
  в `<head>` layout подключён `@vite([...])`.
- **Сборка**: `npm run build` (или `npm run dev` в дополнительном терминале).
- **Очередь**: событие `ShouldBroadcast` уходит через очередь (ЛР10), нужен
  работающий `php artisan queue:work`.

## Как проверить

```bash
composer install && cp .env.example .env
php artisan key:generate && touch database/database.sqlite
php artisan migrate --seed
npm ci && npm run build
php artisan serve          # терминал 1
php artisan queue:work     # терминал 2
```

1. Установить `BROADCAST_CONNECTION=pusher`, заполнить ключи Pusher в `.env` (кластер `eu`) и выполнить `npm run build`.
2. Открыть сайт в двух окнах: в одном — список новостей (любой пользователь
   на сайте), во втором — войти модератором и создать статью.
3. В первом окне появится всплывающее уведомление «Добавлена новая статья»
   со ссылкой.

Без реальных ключей Pusher можно проверить серверную часть офлайн:
`BROADCAST_CONNECTION=log` — при создании статьи в
`storage/logs/laravel.log` появится запись `Broadcasting [App\Events\NewArticleEvent] on channels [test] with payload {...}`.
