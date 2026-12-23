<!-- Перечисляет маршруты REST API, поля запросов и правила передачи Bearer-токена. -->
# ЛР15 — REST API

Запуск описан в [общем README](../README.md). Запросы можно отправлять из Postman, Insomnia или curl. Для закрытых маршрутов передавайте `Authorization: Bearer <token>`. Вход возвращает `token`, выход отзывает предъявленный токен.

| Метод | Путь | Данные или доступ |
|---|---|---|
| POST | `/api/register` | `name`, `email`, `password`. Создаёт читателя. |
| POST | `/api/login` | `email`, `password`. |
| GET | `/api/user` | Вошедший пользователь. |
| POST | `/api/logout` | Вошедший пользователь. |
| GET | `/api/articles?page=2` | Публичный список с пагинацией. |
| GET | `/api/articles/{id}` | Статья и подтверждённые комментарии. |
| POST | `/api/articles` | Модератор. Поля `name`, `date`, `shortDesc`, `desc`, необязательные `preview_image` и `full_image`. |
| PUT/PATCH | `/api/articles/{id}` | Модератор. PUT принимает полную форму, PATCH — изменённые поля. |
| DELETE | `/api/articles/{id}` | Модератор. |

Для JSON-запросов укажите `Content-Type: application/json`. Тестовые учётные записи приведены в [общем README](../README.md).
