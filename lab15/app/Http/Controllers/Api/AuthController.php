<?php
// Регистрирует читателей для API, выдаёт Bearer-токен при входе и отзывает предъявленный токен при выходе.

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function register(RegisterUserRequest $request): JsonResponse
    {
        $user = User::create($request->validated() + [
            'role_id' => Role::firstOrCreate(['name' => 'reader'])->id,
        ]);

        // Ответ 201 содержит созданного пользователя. Поля из hidden модель исключит из JSON.
        return response()->json(['user' => $user], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();
        $user = User::where('email', $credentials['email'])->first();

        if ($user === null || !Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Неверный email или пароль.'], 401);
        }

        return response()->json([
            'user' => $user,
            'token_type' => 'Bearer',
            // Клиент получает исходный токен при входе и передаёт его в заголовке Authorization.
            'token' => $user->createToken('api')->plainTextToken,
        ]);
    }

    public function logout(Request $request): Response
    {
        // Отзываем токен, с которым пришёл запрос. Другие токены пользователя остаются действительными.
        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->noContent();
    }
}
