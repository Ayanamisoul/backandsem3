{{-- Показывает форму входа и ошибки. Передаёт email и пароль в обработчик POST /login. --}}
@extends('layouts.main')

@section('title', 'Вход')

@section('content')
    <h1>Вход</h1>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="signin-form" action="{{ route('login.submit') }}" method="POST">
        {{-- Запрос входа относится к веб-сессии и проходит проверку CSRF. --}}
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password">
        </div>
        <button type="submit">Войти</button>
    </form>
@endsection
