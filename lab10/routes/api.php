<?php
// Подключает защищённый GET /api/user, который показывает текущего пользователя.

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
