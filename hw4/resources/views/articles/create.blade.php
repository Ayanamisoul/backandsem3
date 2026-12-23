{{-- Рисует форму создания статьи, добавляет CSRF-токен и показывает ошибки проверки. --}}
@extends('layouts.main')

@section('title', 'Создание новости')

@section('content')
    <h1>Создание новости</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Отправка формы вызывает articles.store. Проверка обязательных полей выполняется на сервере. --}}
    <form class="signin-form" action="{{ route('articles.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Заголовок</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>
        <div class="form-group">
            <label for="date">Дата</label>
            <input type="date" id="date" name="date" value="{{ old('date') }}">
        </div>
        <div class="form-group">
            <label for="preview_image">Файл превью-изображения (например, preview.jpg)</label>
            <input type="text" id="preview_image" name="preview_image" value="{{ old('preview_image') }}">
        </div>
        <div class="form-group">
            <label for="full_image">Файл полного изображения (например, full.jpeg)</label>
            <input type="text" id="full_image" name="full_image" value="{{ old('full_image') }}">
        </div>
        <div class="form-group">
            <label for="shortDesc">Краткое описание</label>
            <input type="text" id="shortDesc" name="shortDesc" value="{{ old('shortDesc') }}">
        </div>
        <div class="form-group">
            <label for="desc">Полное описание</label>
            <textarea id="desc" name="desc" rows="6" style="width: 100%;">{{ old('desc') }}</textarea>
        </div>
        <button type="submit">Сохранить</button>
    </form>
@endsection
