<?php
// Регистрирует пользователя как читателя, управляет веб-сессией и токеном Sanctum при входе и выходе.

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    /**
     * Отправляет страницу регистрации
     */
    public function create()
    {
        return view('auth.signin');
    }

    /**
     * Валидация данных формы и сохранение нового пользователя в БД.
     * После регистрации — redirect на форму авторизации.
     */
    public function registration(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|min:2|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ], [
            'name.required'     => 'Поле "Имя" обязательно для заполнения',
            'name.min'          => 'Поле "Имя" должно содержать минимум 2 символа',
            'email.required'    => 'Поле "Email" обязательно для заполнения',
            'email.email'       => 'Введите корректный email',
            'email.unique'      => 'Пользователь с таким email уже зарегистрирован',
            'password.required' => 'Поле "Пароль" обязательно для заполнения',
            'password.min'      => 'Пароль должен содержать минимум 6 символов',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => $validated['password'],
            'role_id'  => Role::firstOrCreate(['name' => 'reader'])->id,
        ]);

        return redirect()->route('login')->with('success', 'Регистрация прошла успешно, войдите в систему');
    }

    /**
     * Отправляет страницу авторизации
     */
    public function loginForm()
    {
        return view('auth.login');
    }

    /**
     * Аутентификация пользователя с присвоением токена аутентификации.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Поле "Email" обязательно для заполнения',
            'email.email'       => 'Введите корректный email',
            'password.required' => 'Поле "Пароль" обязательно для заполнения',
        ]);

        // Сначала находим учётную запись по email, затем сравниваем введённый пароль с хешем.
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['email' => 'Неверный email или пароль'])->onlyInput('email');
        }

        // Аутентификация пользователя + присвоение токена аутентификации
        Auth::login($user);
        // Вход в веб-версию держится на cookie сессии. Токен сохраняем в сессии для отзыва при выходе.
        $token = $user->createToken('auth_token')->plainTextToken;
        $request->session()->put('auth_token', $token);
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Выход: удаление токена аутентификации, аннулирование сессии
     * и обновление токена csrf. Redirect на главную страницу.
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        $sessionToken = $request->session()->get('auth_token');
        // При выходе удаляем токен этой сессии. Для Bearer-запроса используем предъявленный токен.
        $token = $sessionToken
            ? PersonalAccessToken::findToken($sessionToken)
            : $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $user->tokens()->whereKey($token->getKey())->delete();
        }

        // Завершаем веб-сессию и меняем CSRF-токен, чтобы старые формы больше не проходили проверку.
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
