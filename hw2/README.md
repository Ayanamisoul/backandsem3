# ДЗ2. Папки и настройки Laravel

## Запуск

Из папки задания выполни команды и открой адрес, который появится в терминале.

```text
composer run setup
php artisan serve
```

## Что показать на защите

**Что показать.** Открой дерево папки `hw2`. Объясни, где обработчики, маршруты, шаблоны, настройки, схема базы и файлы, доступные браузеру.

1. [`routes/web.php`](./routes/web.php) → [`app/Http/Controllers/MainController.php`](./app/Http/Controllers/MainController.php). Покажи, как маршрут передаёт запрос контроллеру и тот возвращает Blade-представление из `resources/views`.
2. [`config/app.php`](./config/app.php). Найди `name`, `env`, `debug`, `url`, `timezone`, `locale`, `fallback_locale`, `faker_locale`, параметры ключей и режим обслуживания.
3. [`.env.example`](./.env.example). Покажи, какие значения берутся из окружения. В шаблоне заданы название «Новости Laravel», локаль `ru`, запасной язык `en` и часовой пояс `Europe/Moscow`.

**Что говорить.** «`routes` сопоставляет адрес и обработчик. `app` содержит код приложения, `resources` — шаблоны и исходники интерфейса, `public` — файлы для браузера. `config` хранит настройки, `database` — миграции, фабрики и сидеры, `storage` — логи и временные файлы, `vendor` — зависимости, `bootstrap` — запуск приложения, `tests` — тесты. Название, язык и часовой пояс Laravel берёт из окружения через `config/app.php`».
