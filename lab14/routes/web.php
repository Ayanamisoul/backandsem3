<?php
// Подключает веб-маршруты статей, комментариев и уведомлений. Карточка использует посредник записи просмотров.

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

// Главная страница — вызов метода контроллера при входящем запросе
// Имена маршрутов позволяют собирать ссылки в Blade через route() по имени.
Route::get('/', [MainController::class, 'index'])->name('home');

// Страница galery — отображение full_image
Route::get('/galery/{id}', [MainController::class, 'gallery'])->name('gallery');

// Для статической страницы достаточно вернуть шаблон прямо из маршрута.
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contacts', function () {
    $contacts = [
        ['name' => 'Телефон', 'value' => '+7 (999) 123-45-67'],
        ['name' => 'Email', 'value' => 'info@example.com'],
        ['name' => 'Адрес', 'value' => 'г. Москва, ул. Примерная, д. 1'],
        ['name' => 'Режим работы', 'value' => 'Пн-Пт, 9:00 - 18:00'],
    ];

    // Ключ contacts становится переменной $contacts в шаблоне.
    return view('contacts', ['contacts' => $contacts]);
})->name('contacts');

// Гость: регистрация и авторизация
Route::get('/signin', [AuthController::class, 'create'])->name('signin');
// Отправка формы идёт на тот же адрес методом POST и вызывает обработчик регистрации.
Route::post('/signin', [AuthController::class, 'registration'])->name('signin.submit');
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
// GET открывает форму входа, POST передаёт введённые данные в AuthController.
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Публичный просмотр списка новостей
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

// CRUD новостей — только для авторизованных пользователей (Sanctum)
// Для изменения статей требуется вход. Чтение вынесено в публичные маршруты.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit')->whereNumber('article');
    // Сохраняем оба метода обновления из ресурсного маршрута ЛР5.
    Route::match(['PUT', 'PATCH'], '/articles/{article}', [ArticleController::class, 'update'])->name('articles.update')->whereNumber('article');
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy')->whereNumber('article');

    // Выход: удаление токена, аннулирование сессии, обновление csrf
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/notifications/{notification}/open', NotificationController::class)
        ->whereUuid('notification')->name('notifications.open');
});

// Страница одной новости — публичная (после /articles/create)
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->name('articles.show')->whereNumber('article')->middleware('article.view');

// Комментарии
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store')->whereNumber('article');
    Route::get('/comments/mine', [CommentController::class, 'mine'])->name('comments.mine');
    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit')->whereNumber('comment');
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update')->whereNumber('comment');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy')->whereNumber('comment');

    // Модерация комментариев (только модератор)
    Route::get('/comments', [CommentController::class, 'index'])->name('comments.index');
    Route::post('/comments/{comment}/accept', [CommentController::class, 'accept'])->name('comments.accept')->whereNumber('comment');
    Route::post('/comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject')->whereNumber('comment');
});
