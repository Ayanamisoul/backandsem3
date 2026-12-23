<?php
// Регистрирует REST API для регистрации, входа, выхода, текущего пользователя и CRUD статей.

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Laravel добавляет этим маршрутам префикс /api при загрузке routes/api.php.
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Список и просмотр открыты гостям, а операции записи объявлены в защищённой группе ниже.
Route::get('/articles', [ArticleController::class, 'index'])->name('api.articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->whereNumber('article')->middleware('article.view')->name('api.articles.show');

// Sanctum определяет пользователя. Права на конкретную статью проверяет политика.
Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/user', fn (Request $request) => response()->json($request->user()));
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('articles', ArticleController::class)
        ->only(['store', 'update', 'destroy'])
        ->names([
            'store' => 'api.articles.store',
            'update' => 'api.articles.update',
            'destroy' => 'api.articles.destroy',
        ]);
});
