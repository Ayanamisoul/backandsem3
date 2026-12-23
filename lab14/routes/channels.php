<?php
// Проверяет доступ к личному каналу вещания по идентификатору пользователя.

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->id === (string) $id;
});
