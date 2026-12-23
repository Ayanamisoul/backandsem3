<?php
// Проверяет email и пароль перед входом через веб-форму или API.

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    // Здесь проверяется формат полей. Сравнение пароля с хешем выполняет контроллер.
    public function rules(): array
    {
        return [
            'email'    => 'required|email',
            'password' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'Поле "Email" обязательно для заполнения',
            'email.email'       => 'Введите корректный email',
            'password.required' => 'Поле "Пароль" обязательно для заполнения',
        ];
    }
}
