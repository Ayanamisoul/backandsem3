# Файлы ЛР4–15 и порядок показа

Сначала покажи результат в браузере или терминале. Затем открой файлы в указанном порядке и найди нужный метод. Первый комментарий в файле можно использовать как короткое объяснение его роли.

Пути в каждом разделе относятся к папке этой лабораторной. Для синтаксиса JSON, файлов фиксации версий и изображений пояснения приведены под порядком показа.

[ЛР4](#lab4) · [ЛР5](#lab5) · [ЛР6](#lab6) · [ЛР7](#lab7) · [ЛР8](#lab8) · [ЛР9](#lab9)

[ЛР10](#lab10) · [ЛР11](#lab11) · [ЛР12](#lab12) · [ЛР13](#lab13) · [ЛР14](#lab14) · [ЛР15](#lab15)

<a name="lab4"></a>

## ЛР4. Новости из базы

**Демонстрация.** Нажми «Новости (БД)» → заголовок → фото → «Назад к списку».

1. [`routes/web.php`](lab4/routes/web.php). Начни с `GET /articles` и `GET /articles/{article}`. Покажи, что один адрес открывает список, второй передаёт ID статьи.
2. [`app/Http/Controllers/ArticleController.php`](lab4/app/Http/Controllers/ArticleController.php). В `index()` покажи запрос по дате. В `show(Article $article)` покажи передачу модели в Blade.
3. [`resources/views/articles/index.blade.php`](lab4/resources/views/articles/index.blade.php). Найди ссылку на `articles.show` у названия и превью.
4. [`resources/views/articles/show.blade.php`](lab4/resources/views/articles/show.blade.php). Покажи полный текст и ссылку на исходное изображение.

**Если спросят подробнее.**

- [`app/Models/Article.php`](lab4/app/Models/Article.php). Открой `$fillable`, если спросят о модели.
- [`database/migrations/2026_10_03_205941_create_articles_table.php`](lab4/database/migrations/2026_10_03_205941_create_articles_table.php). Покажи схему таблицы.
- [`database/factories/ArticleFactory.php`](lab4/database/factories/ArticleFactory.php). Покажи, как Faker генерирует запись.
- [`database/seeders/DatabaseSeeder.php`](lab4/database/seeders/DatabaseSeeder.php). Найди вызов фабрики для десяти статей.

<details>
<summary>Файлы данных, версий и изображений в ЛР4</summary>

- [`composer.json`](lab4/composer.json). Перечисляет PHP-зависимости, автозагрузку классов и команды установки, запуска и тестов.
- [`composer.lock`](lab4/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package.json`](lab4/package.json). Описывает JavaScript-зависимости и команды Vite для разработки и сборки.
- [`public/articles.json`](lab4/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab4/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab4/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab4/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab4/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab4/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>

<a name="lab5"></a>

## ЛР5. CRUD и пагинация

**Демонстрация.** Открой вторую страницу, создай учебную новость, измени заголовок и удали её.

1. [`routes/web.php`](lab5/routes/web.php). Найди `Route::resource()` и перечисли действия контроллера.
2. [`app/Http/Controllers/ArticleController.php`](lab5/app/Http/Controllers/ArticleController.php). Начни с `paginate(3)` в `index()`, затем покажи `store()`, `update()` и `destroy()`.
3. [`resources/views/articles/index.blade.php`](lab5/resources/views/articles/index.blade.php). Покажи пагинацию, ссылки на карточки и форму удаления.
4. [`resources/views/articles/edit.blade.php`](lab5/resources/views/articles/edit.blade.php). Покажи заполненную форму, `@csrf` и `@method('PUT')`.

**Если спросят подробнее.**

- [`resources/views/articles/create.blade.php`](lab5/resources/views/articles/create.blade.php). Покажи форму создания и вывод ошибок.
- [`database/migrations/2026_12_11_000001_make_article_images_nullable.php`](lab5/database/migrations/2026_12_11_000001_make_article_images_nullable.php). Объясни, почему поля изображений можно оставить пустыми.

<details>
<summary>Файлы данных, версий и изображений в ЛР5</summary>

- [`composer.json`](lab5/composer.json). Перечисляет PHP-зависимости, автозагрузку классов и команды установки, запуска и тестов.
- [`composer.lock`](lab5/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package.json`](lab5/package.json). Описывает JavaScript-зависимости и команды Vite для разработки и сборки.
- [`public/articles.json`](lab5/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab5/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab5/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab5/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab5/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab5/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>

<a name="lab6"></a>

## ЛР6. Регистрация и Sanctum

**Демонстрация.** Гостем открой `/articles/create`, войди, открой форму создания и повтори после выхода.

1. [`routes/web.php`](lab6/routes/web.php). Найди `/signin`, `/login`, `/logout` и защищённую группу `auth:sanctum`.
2. [`app/Http/Controllers/AuthController.php`](lab6/app/Http/Controllers/AuthController.php). Покажи `registration()`, `login()` и `logout()`. Отдельно укажи проверку пароля, создание токена и завершение сессии.
3. [`app/Models/User.php`](lab6/app/Models/User.php). Покажи `HasApiTokens`, `casts()` с `hashed` и `$hidden`.
4. [`resources/views/auth/login.blade.php`](lab6/resources/views/auth/login.blade.php). Покажи POST формы и CSRF.

**Если спросят подробнее.**

- [`routes/api.php`](lab6/routes/api.php). Покажи защищённый `GET /api/user`.
- [`database/migrations/2026_11_30_142405_create_personal_access_tokens_table.php`](lab6/database/migrations/2026_11_30_142405_create_personal_access_tokens_table.php). Покажи таблицу, где Sanctum хранит хеши токенов.

<details>
<summary>Файлы данных, версий и изображений в ЛР6</summary>

- [`composer.json`](lab6/composer.json). Перечисляет PHP-зависимости, включая Sanctum, и команды настройки, разработки и тестов.
- [`composer.lock`](lab6/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package.json`](lab6/package.json). Описывает JavaScript-зависимости и команды Vite для разработки и сборки.
- [`public/articles.json`](lab6/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab6/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab6/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab6/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab6/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab6/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>

<a name="lab7"></a>

## ЛР7. Роли, политики и комментарии

**Демонстрация.** Читателем оставь комментарий и получи `403` на `/articles/create`. Модератором создай, измени и удали учебную новость.

1. [`app/Providers/AppServiceProvider.php`](lab7/app/Providers/AppServiceProvider.php). Покажи регистрацию политик и `Gate::before`. Назови условие для роли `moderator`.
2. [`app/Policies/ArticlePolicy.php`](lab7/app/Policies/ArticlePolicy.php). Покажи решение для пользователя, который доходит до политики.
3. [`app/Http/Controllers/ArticleController.php`](lab7/app/Http/Controllers/ArticleController.php). Найди `authorize()` в действиях создания, изменения и удаления.
4. [`resources/views/articles/index.blade.php`](lab7/resources/views/articles/index.blade.php). Покажи, откуда берутся кнопки и почему видимость зависит от `@can`.
5. [`app/Policies/CommentPolicy.php`](lab7/app/Policies/CommentPolicy.php). Объясни право модератора редактировать и удалять комментарии.

**Если спросят подробнее.**

- [`database/migrations/2026_11_30_150100_add_role_id_to_users_table.php`](lab7/database/migrations/2026_11_30_150100_add_role_id_to_users_table.php). Покажи связь пользователя с ролью.
- [`app/Http/Controllers/CommentController.php`](lab7/app/Http/Controllers/CommentController.php). В `store()` покажи, откуда берётся ID автора комментария.

<details>
<summary>Файлы данных, версий и изображений в ЛР7</summary>

- [`composer.json`](lab7/composer.json). Перечисляет PHP-зависимости, включая Sanctum, и команды настройки, разработки и тестов.
- [`composer.lock`](lab7/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package.json`](lab7/package.json). Описывает JavaScript-зависимости и команды Vite для разработки и сборки.
- [`public/articles.json`](lab7/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab7/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab7/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab7/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab7/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab7/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>

<a name="lab8"></a>

## ЛР8. Письмо модератору

**Демонстрация.** Создай новость модератором и найди её заголовок в `storage/logs/laravel.log` при `MAIL_MAILER=log`.

1. [`app/Http/Controllers/ArticleController.php`](lab8/app/Http/Controllers/ArticleController.php). В `store()` покажи сохранение статьи, выбор модераторов и `Mail::to()`.
2. [`app/Mail/NewArticleMail.php`](lab8/app/Mail/NewArticleMail.php). Покажи, откуда берутся тема и имя Blade-шаблона.
3. [`resources/views/mail/new-article.blade.php`](lab8/resources/views/mail/new-article.blade.php). Покажи, как в письмо попадают заголовок, описание и ссылка.
4. [`config/mail.php`](lab8/config/mail.php). Покажи, где выбирается почтовый транспорт.

**Если спросят подробнее.**

- [`app/Policies/CommentPolicy.php`](lab8/app/Policies/CommentPolicy.php). Для ДЗ4 покажи сравнение ID пользователя с `user_id` записи.
- [`resources/views/comments/mine.blade.php`](lab8/resources/views/comments/mine.blade.php). Покажи страницу «Мои комментарии» и кнопки автора.

<details>
<summary>Файлы данных, версий и изображений в ЛР8</summary>

- [`composer.json`](lab8/composer.json). Перечисляет PHP-зависимости, включая Sanctum, и команды настройки, разработки и тестов.
- [`composer.lock`](lab8/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package.json`](lab8/package.json). Описывает JavaScript-зависимости и команды Vite для разработки и сборки.
- [`public/articles.json`](lab8/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab8/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab8/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab8/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab8/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab8/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>

<a name="lab9"></a>

## ЛР9. Модерация

**Демонстрация.** Читателем отправь комментарий. Модератором прими его в `/comments`, обнови карточку и покажи результат.

1. [`database/migrations/2026_11_30_160000_add_confirmed_to_comments_table.php`](lab9/database/migrations/2026_11_30_160000_add_confirmed_to_comments_table.php). Покажи `confirmed` и сохранение видимости старых комментариев.
2. [`app/Http/Controllers/CommentController.php`](lab9/app/Http/Controllers/CommentController.php). Найди `store()`, `accept()`, `reject()` и сброс статуса при изменении текста.
3. [`resources/views/comments/index.blade.php`](lab9/resources/views/comments/index.blade.php). Покажи, как кнопки передают действие и версию текста.
4. [`resources/views/articles/show.blade.php`](lab9/resources/views/articles/show.blade.php). Покажи, где карточка выводит подтверждённые комментарии.

<details>
<summary>Файлы данных, версий и изображений в ЛР9</summary>

- [`composer.json`](lab9/composer.json). Перечисляет PHP-зависимости, включая Sanctum, и команды настройки, разработки и тестов.
- [`composer.lock`](lab9/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package.json`](lab9/package.json). Описывает JavaScript-зависимости и команды Vite для разработки и сборки.
- [`public/articles.json`](lab9/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab9/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab9/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab9/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab9/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab9/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>

<a name="lab10"></a>

## ЛР10. Очередь писем

**Демонстрация.** Создай статью при остановленном воркере, покажи запись в `jobs`, затем выполни `php artisan queue:work --once`.

1. [`app/Http/Controllers/ArticleController.php`](lab10/app/Http/Controllers/ArticleController.php). Найди `VeryLongJob::dispatch()` после сохранения статьи.
2. [`app/Jobs/VeryLongJob.php`](lab10/app/Jobs/VeryLongJob.php). Покажи `ShouldQueue` и `handle()`, где воркер отправляет письмо.
3. [`config/queue.php`](lab10/config/queue.php). Покажи параметры драйвера `database` и обработки неудачных задач.
4. [`database/migrations/0001_01_01_000002_create_jobs_table.php`](lab10/database/migrations/0001_01_01_000002_create_jobs_table.php). Покажи таблицы, в которых Laravel хранит задания.

<details>
<summary>Файлы данных, версий и изображений в ЛР10</summary>

- [`composer.json`](lab10/composer.json). Перечисляет PHP-зависимости, включая Sanctum, и команды настройки, разработки и тестов.
- [`composer.lock`](lab10/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package.json`](lab10/package.json). Описывает JavaScript-зависимости и команды Vite для разработки и сборки.
- [`public/articles.json`](lab10/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab10/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab10/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab10/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab10/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab10/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>

<a name="lab11"></a>

## ЛР11. Вещание в браузер

**Демонстрация.** При настроенном Pusher опубликуй статью во втором окне. Покажи баннер в первом. В режиме `log` покажи событие в логе.

1. [`app/Http/Controllers/ArticleController.php`](lab11/app/Http/Controllers/ArticleController.php). Найди, где публикация вызывает `NewArticleEvent::dispatch()`.
2. [`app/Events/NewArticleEvent.php`](lab11/app/Events/NewArticleEvent.php). Покажи `ShouldBroadcast`, канал `test` и поля ID и названия в `broadcastWith()`.
3. [`resources/js/echo.js`](lab11/resources/js/echo.js). Покажи, где Echo получает ключ и кластер Pusher.
4. [`resources/js/components/App.vue`](lab11/resources/js/components/App.vue). Покажи подписку на событие и баннер со ссылкой.
5. [`resources/js/app.js`](lab11/resources/js/app.js). Покажи, где компонент монтируется в `#app`.

<details>
<summary>Файлы данных, версий и изображений в ЛР11</summary>

- [`composer.json`](lab11/composer.json). Подключает Laravel, Sanctum и Pusher. Команда setup готовит окружение, базу и сборку Vue.
- [`composer.lock`](lab11/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package-lock.json`](lab11/package-lock.json). Фиксирует точные версии npm-пакетов для повторяемой установки через npm ci.
- [`package.json`](lab11/package.json). Перечисляет зависимости Vue, Echo и Pusher и команды запуска и сборки Vite.
- [`public/articles.json`](lab11/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab11/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab11/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab11/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab11/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab11/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>

<a name="lab12"></a>

## ЛР12. Уведомления в базе

**Демонстрация.** Модератором опубликуй новость. Читателем открой уведомление и покажи, что счётчик уменьшился.

1. [`app/Http/Controllers/ArticleController.php`](lab12/app/Http/Controllers/ArticleController.php). Покажи выбор читателей и создание уведомлений в транзакции публикации.
2. [`app/Notifications/NewArticleNotification.php`](lab12/app/Notifications/NewArticleNotification.php). Найди `via()` с каналом `database` и `toDatabase()` с содержимым.
3. [`resources/views/notifications/menu.blade.php`](lab12/resources/views/notifications/menu.blade.php). Покажи счётчик и POST на открытие уведомления.
4. [`app/Http/Controllers/NotificationController.php`](lab12/app/Http/Controllers/NotificationController.php). Покажи поиск уведомления у вошедшего пользователя, `markAsRead()` и переход к статье.

<details>
<summary>Файлы данных, версий и изображений в ЛР12</summary>

- [`composer.json`](lab12/composer.json). Подключает Laravel, Sanctum и Pusher. Команда setup готовит окружение, базу и сборку Vue.
- [`composer.lock`](lab12/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package-lock.json`](lab12/package-lock.json). Фиксирует точные версии npm-пакетов для повторяемой установки через npm ci.
- [`package.json`](lab12/package.json). Перечисляет зависимости Vue, Echo и Pusher и команды запуска и сборки Vite.
- [`public/articles.json`](lab12/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab12/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab12/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab12/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab12/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab12/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>

<a name="lab13"></a>

## ЛР13. Кэш списка и карточки

**Демонстрация.** Открой страницы 1 и 2. Затем одобри комментарий и обнови ранее открытую карточку.

1. [`app/Services/ArticleCache.php`](lab13/app/Services/ArticleCache.php). Начни с `page()` и `details()`. Назови ключ страницы, срок в 10 минут и бессрочную карточку до сброса.
2. [`app/Http/Controllers/ArticleController.php`](lab13/app/Http/Controllers/ArticleController.php). Покажи `forgetPages()` после создания и `flush()` после редактирования или удаления.
3. [`app/Http/Controllers/CommentController.php`](lab13/app/Http/Controllers/CommentController.php). Покажи вызов `forgetDetails()` после изменений публичных комментариев.
4. [`app/Models/Article.php`](lab13/app/Models/Article.php). Найди связь `approvedComments()`, которую сервис загружает для карточки.

<details>
<summary>Файлы данных, версий и изображений в ЛР13</summary>

- [`composer.json`](lab13/composer.json). Подключает Laravel, Sanctum и Pusher. Команда setup готовит окружение, базу и сборку Vue.
- [`composer.lock`](lab13/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package-lock.json`](lab13/package-lock.json). Фиксирует точные версии npm-пакетов для повторяемой установки через npm ci.
- [`package.json`](lab13/package.json). Перечисляет зависимости Vue, Echo и Pusher и команды запуска и сборки Vite.
- [`public/articles.json`](lab13/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab13/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab13/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab13/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab13/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab13/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>

<a name="lab14"></a>

## ЛР14. Просмотры и планировщик

**Демонстрация.** Открой статью дважды, выполни `php artisan schedule:list` и `php artisan schedule:run`. Покажи цифры в почтовом логе.

1. [`routes/web.php`](lab14/routes/web.php). Покажи, что у GET-маршрута карточки есть `article.view`.
2. [`app/Http/Middleware/RecordArticleView.php`](lab14/app/Http/Middleware/RecordArticleView.php). Покажи проверку успешного GET и запись URL.
3. [`app/Console/Commands/MailDailyStatistics.php`](lab14/app/Console/Commands/MailDailyStatistics.php). Покажи расчёт просмотров и комментариев за день и отправку модераторам.
4. [`routes/console.php`](lab14/routes/console.php). Найди `everyMinute()` и `withoutOverlapping()`.

**Если спросят подробнее.**

- [`bootstrap/app.php`](lab14/bootstrap/app.php). Покажи, где имя `article.view` связано с классом middleware.

<details>
<summary>Файлы данных, версий и изображений в ЛР14</summary>

- [`composer.json`](lab14/composer.json). Подключает Laravel, Sanctum и Pusher. Команда setup готовит окружение, базу и сборку Vue.
- [`composer.lock`](lab14/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package-lock.json`](lab14/package-lock.json). Фиксирует точные версии npm-пакетов для повторяемой установки через npm ci.
- [`package.json`](lab14/package.json). Перечисляет зависимости Vue, Echo и Pusher и команды запуска и сборки Vite.
- [`public/articles.json`](lab14/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab14/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab14/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab14/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab14/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab14/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>

<a name="lab15"></a>

## ЛР15. REST API

**Демонстрация.** В Postman покажи публичный GET списка, вход, создание с токеном модератора, частичное обновление и удаление.

1. [`routes/api.php`](lab15/routes/api.php). Покажи открытое чтение и группу `auth:sanctum` для операций записи.
2. [`app/Http/Controllers/Api/AuthController.php`](lab15/app/Http/Controllers/Api/AuthController.php). Начни с получения токена при входе и его отзыва при выходе.
3. [`app/Http/Controllers/Api/ArticleController.php`](lab15/app/Http/Controllers/Api/ArticleController.php). Покажи JSON-ответы, `201` и заголовок `Location` при создании, `204` при удалении.
4. [`app/Http/Requests/SaveArticleRequest.php`](lab15/app/Http/Requests/SaveArticleRequest.php). Покажи `authorize()` и правила для частичного `PATCH`.
5. [`app/Services/ArticlePublisher.php`](lab15/app/Services/ArticlePublisher.php). Покажи, как API и веб-форма используют один процесс публикации.

**Если спросят подробнее.**

- [`README.md`](lab15/README.md). Открой таблицу маршрутов и полей, когда потребуется сверить запрос Postman.

<details>
<summary>Файлы данных, версий и изображений в ЛР15</summary>

- [`composer.json`](lab15/composer.json). Подключает Laravel, Sanctum и Pusher. Команда setup готовит окружение, базу и сборку Vue.
- [`composer.lock`](lab15/composer.lock). Фиксирует точные версии PHP-пакетов, которые устанавливает composer install.
- [`package-lock.json`](lab15/package-lock.json). Фиксирует точные версии npm-пакетов для повторяемой установки через npm ci.
- [`package.json`](lab15/package.json). Перечисляет зависимости Vue, Echo и Pusher и команды запуска и сборки Vite.
- [`public/articles.json`](lab15/public/articles.json). Хранит данные главной страницы и галереи, включая название, описание и пути к изображениям.
- [`public/favicon.ico`](lab15/public/favicon.ico). Иконка, которую браузер запрашивает для вкладки сайта.
- [`public/images/full.jpeg`](lab15/public/images/full.jpeg). Полноразмерное изображение, соответствующее preview.jpg. Открывается из галереи или карточки.
- [`public/images/full_2.jpeg`](lab15/public/images/full_2.jpeg). Полноразмерное изображение, соответствующее preview_2.jpg. Открывается из галереи или карточки.
- [`public/images/preview.jpg`](lab15/public/images/preview.jpg). Миниатюра первого изображения. Выводится в списке новостей и ведёт к просмотру.
- [`public/images/preview_2.jpg`](lab15/public/images/preview_2.jpg). Миниатюра второго изображения. Выводится в списке новостей и ведёт к просмотру.

</details>
