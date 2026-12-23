{{-- Показывает форму регистрации, ошибки полей и ссылку на вход. Регистрация сохраняет нового пользователя. --}}
@extends('layouts.main')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="errors">
            <ul>
                {{-- При ошибках Laravel возвращает форму с сообщениями проверки полей. --}}
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('signin.submit') }}" method="POST" class="signin-form">
        {{-- Laravel сверит этот токен с веб-сессией при отправке формы. --}}
        @csrf

        <div class="form-group">
            <label for="name">Имя:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit">Зарегистрироваться</button>
    </form>
@endsection