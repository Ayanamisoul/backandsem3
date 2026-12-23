<?php
// Связывает главную, галерею и регистрацию с обработчиками. Ресурсный маршрут открывает CRUD статей.

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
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

// Страница регистрации (форма)
Route::get('/signin', [AuthController::class, 'create'])->name('signin');

// Обработка формы регистрации (валидация + JSON-ответ)
// Отправка формы идёт на тот же адрес методом POST и вызывает обработчик регистрации.
Route::post('/signin', [AuthController::class, 'registration'])->name('signin.submit');

// CRUD новостей (модель Article)
// Ресурсный маршрут связывает методы HTTP и адреса со стандартными действиями контроллера.
Route::resource('articles', ArticleController::class);