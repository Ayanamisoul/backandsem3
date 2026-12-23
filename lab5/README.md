<!-- Описывает запуск ЛР5, пагинацию, формы и операции CRUD статей. -->
# ЛР5 — Пагинация и CRUD новостей

Blade. Route. Controller. Request. Validate. CSRF. Paginate. CRUD.

## Что реализовано

- **Пагинация**: список новостей выводится по 3 статьи на страницу
  (`Article::orderBy('date', 'desc')->paginate(3)`), внизу списка — ссылки
  страниц (`{{ $articles->links() }}`).
- **CRUD** (`Route::resource('articles', ArticleController::class)`):
  - `GET /articles` — список;
  - `GET /articles/create` — форма создания;
  - `POST /articles` — сохранение с валидацией;
  - `GET /articles/{id}` — страница новости (полное описание, `full_image`);
  - `GET /articles/{id}/edit` — форма редактирования;
  - `PUT/PATCH /articles/{id}` — обновление с валидацией;
  - `DELETE /articles/{id}` — удаление (форма с `@method('DELETE')`).
- **Валидация** при создании и редактировании: `name` — required|min:2|max:255,
  `date` — required|date, `shortDesc` — required|max:200, `desc` — required,
  изображения — nullable. Ошибки выводятся на форме списком.

## Как проверить

```bash
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Открыть `/articles`: создать новость, отправить пустую форму (увидеть ошибки
валидации), отредактировать, удалить, походить по страницам пагинации.
