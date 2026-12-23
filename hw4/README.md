# ДЗ4 (после ЛР7). Доступ автора к своим комментариям

## Запуск

Из папки задания выполни команды и открой адрес, который появится в терминале.

```text
composer run setup
php artisan serve
```

## Что показать на защите

**Где открывать.** Проект из папки `hw4`. Открой отдельные сессии для автора (`reader@example.com`), второго читателя, зарегистрированного через сайт, и модератора (`moderator@example.com`). Пароль обеих учебных учёток `password`.

**Что показать.** Автор открывает список и карточку новости, оставляет комментарий, затем через «Мои комментарии» редактирует текст. Второй читатель видит запись без кнопок правки и удаления. При открытии сохранённого URL формы `/comments/{id}/edit` он получает `403`. Модератор открывает ту же форму успешно. В конце автор удаляет свою тестовую запись.

**В каком порядке открывать файлы.**

1. [`routes/web.php`](./routes/web.php). Покажи публичные `articles.index` и `articles.show`, затем `comments.store`, `comments.mine`, `comments.edit`, `comments.update` и `comments.destroy` в группе `auth:sanctum`.
2. [`database/migrations/2026_11_30_150200_create_comments_table.php`](./database/migrations/2026_11_30_150200_create_comments_table.php) → [`app/Models/Comment.php`](./app/Models/Comment.php). Покажи внешний ключ `user_id` и метод `user()`, который возвращает автора через `belongsTo()`.
3. [`app/Http/Controllers/CommentController.php`](./app/Http/Controllers/CommentController.php). В `store()` покажи `$request->user()->id`. В `edit()`, `update()` и `destroy()` найди `authorize()`. В `mine()` покажи выборку через `comments()` вошедшего пользователя. Обратная связь описана в [`app/Models/User.php`](./app/Models/User.php).
4. [`app/Providers/AppServiceProvider.php`](./app/Providers/AppServiceProvider.php) → [`app/Policies/CommentPolicy.php`](./app/Policies/CommentPolicy.php). Покажи регистрацию политики и разрешение модератору через `Gate::before()`. Для обычного читателя в `update()` и `delete()` сравниваются `$user->id` и `$comment->user_id`.
5. [`resources/views/comments/actions.blade.php`](./resources/views/comments/actions.blade.php). Найди `@can('update', $comment)` и `@can('delete', $comment)`. Этот шаблон общий для карточки и страницы «Мои комментарии».
6. [`resources/views/comments/mine.blade.php`](./resources/views/comments/mine.blade.php) → [`resources/views/layouts/main.blade.php`](./resources/views/layouts/main.blade.php). Покажи список собственных записей, ссылки на статьи и пункт меню, который открывает `comments.mine`.

**Что говорить.** «Laravel определяет, кто вошёл в систему. При создании комментария контроллер сохраняет ID этого пользователя. При правке и удалении `authorize()` вызывает проверку прав. `Gate::before()` разрешает действие модератору, а политика разрешает его обычному читателю, если он автор. Blade показывает кнопки по тем же правилам. Страница “Мои комментарии” берёт записи через связь вошедшего пользователя».
