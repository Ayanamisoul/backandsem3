<!-- Описывает регистрацию, вход, выход и защиту маршрутов Sanctum. -->
# ЛР6 — Регистрация и авторизация через Sanctum

Blade. Route. Controller. Request. Validate. CSRF. Auth. Sanctum.

## Что реализовано

- **Регистрация** (`GET/POST /signin`): `AuthController::registration()`
  валидирует данные (`name`, уникальный `email`, `password` от 6 символов),
  сохраняет пользователя в БД и делает **redirect на форму авторизации**.
- **Авторизация** (`GET/POST /login`): `AuthController::login()` проверяет
  email/пароль (`Hash::check`), выполняет `Auth::login()` и **присваивает токен
  аутентификации** — `$user->createToken('auth_token')`. Токен сохраняется в
  сессии. После входа открывается главная страница.
- **Выход** (`POST /logout`): удаление токена аутентификации
  текущей сессии, **аннулирование сессии**
  (`$request->session()->invalidate()`) и **обновление токена csrf**
  (`$request->session()->regenerateToken()`), redirect на главную.
- **Защита от неавторизованных**: create/store/edit/update/destroy новостей и
  `logout` обёрнуты в `Route::middleware('auth:sanctum')`. Просмотр списка и
  страниц новостей остаётся публичным.
- В навигации: гость видит «Регистрация» и «Вход», авторизованный — «Выход».

## Как проверить

```bash
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

1. Не входя, открыть `/articles/create` — редирект на `/login`.
2. Зарегистрироваться на `/signin` — редирект на форму входа.
3. Войти — попадёте на главную; в таблице `personal_access_tokens`
   появилась запись с токеном.
4. Нажать «Выход» — токен удалён, сессия аннулирована.
