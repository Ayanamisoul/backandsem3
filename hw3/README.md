# ДЗ3 (после ЛР5). CRUD комментариев, связи и каскадное удаление

## Запуск

Из папки задания выполни команды и открой адрес, который появится в терминале.

```text
composer run setup
php artisan serve
```

## Что показать на защите

**Где открывать.** Проект из папки `hw3`. Для показа используй `reader@example.com` и `moderator@example.com`, пароль обеих учебных учёток `password`.

**Что показать.** Модератором создай тестовую статью. Читателем открой её через «Новости (БД)» и добавь два комментария. Модератором отредактируй и удали первый. Второй оставь, зафиксируй ID статьи и проверь, что связанная строка в таблице `comments` исчезла после удаления статьи.

**В каком порядке открывать файлы.**

1. [`routes/web.php`](./routes/web.php). Найди `POST /articles/{article}/comments`, маршрут формы правки, `PATCH` и `DELETE`. Отдельного адреса для чтения комментариев нет, они выводятся на карточке статьи.
2. [`app/Http/Controllers/CommentController.php`](./app/Http/Controllers/CommentController.php). Покажи `store()` → `edit()` → `update()` → `destroy()`. В `store()` покажи создание через связь статьи, в `validateComment()` — общие правила для нового и отредактированного текста.
3. [`app/Http/Controllers/ArticleController.php`](./app/Http/Controllers/ArticleController.php) → [`resources/views/articles/show.blade.php`](./resources/views/articles/show.blade.php). Покажи `show()`, затем список комментариев и форму добавления в Blade. Для формы правки открой [`resources/views/comments/edit.blade.php`](./resources/views/comments/edit.blade.php).
4. [`app/Models/Article.php`](./app/Models/Article.php) → [`app/Models/Comment.php`](./app/Models/Comment.php). Покажи `Article::comments()` с `hasMany()`, затем `Comment::article()` и `Comment::user()` с `belongsTo()`.
5. [`database/migrations/2026_11_30_150200_create_comments_table.php`](./database/migrations/2026_11_30_150200_create_comments_table.php). Найди `article_id` с `cascadeOnDelete()`. Именно внешний ключ удаляет комментарии вместе со статьёй.
6. [`database/factories/CommentFactory.php`](./database/factories/CommentFactory.php) → [`database/seeders/DatabaseSeeder.php`](./database/seeders/DatabaseSeeder.php). Покажи, как фабрика задаёт текст и связи, а сидер добавляет пять учебных комментариев к первым двум статьям при начальном заполнении.

**Что говорить.** «Комментарий хранит текст, ID статьи и ID автора. У статьи может быть несколько комментариев, у каждого комментария одна статья. Создание, правка и удаление идут через `CommentController`, а чтение входит в карточку статьи. Когда удаляю статью, внешний ключ с `cascadeOnDelete()` удаляет её комментарии в базе. Фабрика описывает тестовую запись, сидер добавляет готовые примеры».
