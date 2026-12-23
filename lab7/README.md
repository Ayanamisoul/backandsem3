<!-- Описывает роли, разрешения на действия со статьями и комментариями и порядок проверки. -->
# ЛР7 — Роли пользователей, шлюз и политики

Model. Migration. Seeder. Eloquent. Blade. Controller. Policies. Gate.

## Что реализовано

- **Роли**: таблица `roles` (модератор, читатель), у пользователей поле
  `role_id` (миграция `add_role_id_to_users_table`). Связи:
  `User::role()` (belongsTo), `Role::users()` (hasMany). При регистрации назначается роль читателя.
- **Seeder'ы**: `RoleSeeder` заполняет таблицу ролей; `DatabaseSeeder`
  сохраняет модератора (`moderator@example.com` / `password`), читателей
  (`reader@example.com` / `password`) и новости с комментариями.
- **Шлюз с хуком** (`AppServiceProvider::boot()`): `Gate::before` — модератору
  разрешены любые действия (хук проверяется прежде остальных проверок).
- **Политика статей** (`ArticlePolicy`): create/update/delete возвращают
  `Response::denyWithStatus(403, '...доступно только модератору')` — модератор
  проходит через шлюз, остальные получают запрет с текстом.
- **Комментарии**: модель `Comment` (article_id, user_id, body), связи
  `Article::comments()`, `Comment::article()/user()`. Читатель может
  просматривать новости и **добавлять комментарии**
  (`POST /articles/{id}/comments`). Редактирование и удаление доступны
  модератору через `CommentPolicy` и `Gate::before`.
- **Панель навигации**: вкладка «Создать новость» показывается только
  модератору (`@can('create', Article::class)`); кнопки
  редактирования/удаления в списках — тоже.
- **Свои ответы**: страница ошибки `resources/views/errors/403.blade.php`
  с текстом из исключения (Laravel подхватывает её автоматически),
  тексты запретов заданы в политиках через `Response::denyWithStatus()`.

## Как проверить

```bash
composer install && cp .env.example .env
php artisan key:generate && touch database/database.sqlite
php artisan migrate --seed && php artisan serve
```

- Войти как **читатель**: нет вкладки «Создать новость», нет кнопок
  редактирования; `GET /articles/create` → 403 с сообщением; комментарий
  добавить можно, удалить — нельзя (403).
- Войти как **модератор**: доступны создание/редактирование/удаление новостей
  и редактирование и удаление комментариев.
