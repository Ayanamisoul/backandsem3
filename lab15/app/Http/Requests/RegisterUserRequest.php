<?php
// Проверяет имя, уникальность email и длину пароля перед регистрацией.

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
{
    // Эти правила общие для браузерной регистрации и API.
    public function rules(): array
    {
        return [
            'name'     => 'required|string|min:2|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Поле "Имя" обязательно для заполнения',
            'name.min'          => 'Поле "Имя" должно содержать минимум 2 символа',
            'email.required'    => 'Поле "Email" обязательно для заполнения',
            'email.email'       => 'Введите корректный email',
            'email.unique'      => 'Пользователь с таким email уже зарегистрирован',
            'password.required' => 'Поле "Пароль" обязательно для заполнения',
            'password.min'      => 'Пароль должен содержать минимум 6 символов',
        ];
    }
}
