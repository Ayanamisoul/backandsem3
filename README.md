# backandsem3 — лабораторные работы по Laravel (семестр 3)

Репозиторий с лабораторными работами курса серверной веб-разработки (Laravel 12, PHP 8.2).
Каждая лаборатория — отдельная папка `labN`, содержащая полный проект. Лаборатории
кумулятивные: `labN+1` развивается из `labN`.

## Лабораторные работы 1–15

| Папка на GitHub | Задание в Moodle | Что сделано |
|-------|-------------|-------------|
| [lab1](lab1/) | [ЛР1](https://online.mospolytech.ru/mod/assign/view.php?id=389119) | Маршрутизатор и шаблонизатор Blade: layout, страницы «Главная», «О нас», «Контакты» |
| [lab2](lab2/) | [ЛР2](https://online.mospolytech.ru/mod/assign/view.php?id=389141) | Контроллер `MainController`: главная из JSON-файла, галерея с `full_image` |
| [lab3](lab3/) | [ЛР3](https://online.mospolytech.ru/mod/assign/view.php?id=389144) | Форма регистрации с CSRF, `AuthController` (create/registration), валидация, JSON-ответ |
| [lab4](lab4/) | [ЛР4](https://online.mospolytech.ru/mod/assign/view.php?id=389145) | Модель `Article`, миграция, фабрика (faker), seeder, список и карточка новости из БД |
| [lab5](lab5/) | [ЛР5](https://online.mospolytech.ru/mod/assign/view.php?id=389146) | Пагинация и полный CRUD новостей с валидацией |
| [lab6](lab6/) | [ЛР6](https://online.mospolytech.ru/mod/assign/view.php?id=389147) | Регистрация/вход/выход через Sanctum-токены, защита `auth:sanctum` |
| [lab7](lab7/) | [ЛР7](https://online.mospolytech.ru/mod/assign/view.php?id=389150) | Роли модератор/читатель, шлюз (`Gate::before`), политики статей и комментариев |
| [lab8](lab8/) | [ЛР8](https://online.mospolytech.ru/mod/assign/view.php?id=389155) | Письмо модератору о новой статье (SMTP mail.ru, Mailable) |
| [lab9](lab9/) | [ЛР9](https://online.mospolytech.ru/mod/assign/view.php?id=533997) | Модерация комментариев: поле `confirmed`, интерфейс «принять/отклонить» |
| [lab10](lab10/) | [ЛР10](https://online.mospolytech.ru/mod/assign/view.php?id=389157) | Очередь: `VeryLongJob` на database-драйвере отправляет письмо |
| [lab11](lab11/) | [ЛР11](https://online.mospolytech.ru/mod/assign/view.php?id=533998) | Широковещание через Pusher, Laravel Echo и Vue |
| [lab12](lab12/) | [ЛР12](https://online.mospolytech.ru/mod/assign/view.php?id=533999) | Уведомления читателей в БД и меню непрочитанных |
| [lab13](lab13/) | [ЛР13](https://online.mospolytech.ru/mod/assign/view.php?id=534025) | Кэширование страниц списка, статей и комментариев |
| [lab14](lab14/) | [ЛР14](https://online.mospolytech.ru/mod/assign/view.php?id=534028) | Учёт просмотров и рассылка статистики по расписанию |
| [lab15](lab15/) | [ЛР15](https://online.mospolytech.ru/mod/assign/view.php?id=389159) | REST API для аутентификации и CRUD статей |

[В каком порядке показывать файлы ЛР4–15 на защите](DEFENSE_LABS_4_15.md)

## Домашние задания

| Папка на GitHub | Что показать |
|-------|-------------|
| [hw1 — ДЗ1](hw1/) | Запуск проекта Laravel и скриншот страницы в браузере |
| [hw2 — ДЗ2](hw2/) | Назначение каталогов, настройки приложения, локаль и часовой пояс |
| [hw3 — ДЗ3 после ЛР5](hw3/) | Создание, просмотр, правка и удаление комментариев, связь со статьёй, фабрика и каскадное удаление |
| [hw4 — ДЗ4 после ЛР7](hw4/) | Автор комментария, права владельца и модератора, страница «Мои комментарии» |

Каждое задание запускается из своей папки. В её README есть порядок показа кода и фразы для защиты.

## Домашние задания по Python

| Папка на GitHub | Условие Moodle | Архив для сдачи |
|---|---|---|
| [python-hw1 — ДЗ1](python-hw1/) | [20 задач и тесты](https://online.mospolytech.ru/mod/page/view.php?id=578851) | [python-dz1.zip](python-hw1/python-dz1.zip) |
| [python-hw2 — ДЗ2](python-hw2/) | [17 задач и тесты](https://online.mospolytech.ru/mod/page/view.php?id=578852) | [python-dz2.zip](python-hw2/python-dz2.zip) |

В README каждой папки есть команды запуска, порядок показа кода и фразы для защиты.

## Запуск из свежего клона

Нужны PHP 8.2 или новее с расширением PDO SQLite и Composer с поддержкой ZIP (расширение PHP или утилита unzip/7z). Для ЛР11–15 также нужен Node.js 20.19+ или 22.12+ с npm.

В папках `lab4`–`lab15` команда `composer run setup` подготавливает локальную базу с учебными статьями и аккаунтами. Если клон уже настроен, а список «Новости (БД)» пуст, выполните `php artisan migrate --seed` из папки нужной лабораторной. Повторное заполнение сохраняет существующие статьи и аккаунты.

Перейдите в папку выбранной работы и выполните команды. Они подходят для PowerShell и bash.

```text
cd labN
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:ensure
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
```

`key:ensure` создаёт ключ при первом запуске. При переносе базы вместе с `.env` повторная настройка сохраняет этот ключ и возможность прочитать уже сохранённые сессии.

В ЛР11–15 соберите фронтенд перед запуском:

```text
npm ci
npm run build
```

Запустите `php artisan serve` и откройте `http://127.0.0.1:8000`. Для ЛР6–15 форма входа находится на `/login`.

| Роль | Email для ЛР7–15 | Пароль |
|---|---|---|
| Модератор | `moderator@example.com` | `password` |
| Читатель | `reader@example.com` | `password` |

### Очередь, почта, Pusher и планировщик

- В ЛР10–15 запустите `php artisan queue:work` в отдельном терминале. В исходной конфигурации письма и события записываются в `storage/logs/laravel.log`.
- Для SMTP в ЛР8–15 установите `MAIL_MAILER=smtp`, укажите `MAIL_USERNAME`, пароль приложения в `MAIL_PASSWORD` и разрешённый SMTP-провайдером адрес в `MAIL_FROM_ADDRESS`. Получатели определяются по роли модератора. Для доставки используйте адрес реального модератора в базе.
- Для Pusher в ЛР11–15 установите `BROADCAST_CONNECTION=pusher` и заполните `PUSHER_APP_ID`, `PUSHER_APP_KEY`, `PUSHER_APP_SECRET` и `PUSHER_APP_CLUSTER`. Повторно выполните `npm run build` и перезапустите воркер.
- В ЛР14–15 команда `php artisan schedule:run` запускает запланированную рассылку. Для непрерывной локальной демонстрации используйте `php artisan schedule:work`.
- Маршруты и форматы запросов описаны в [README ЛР15](lab15/README.md).
