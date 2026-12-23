{{-- Подставляет данные существующей статьи и отправляет форму обновления с методом PUT. --}}
@extends('layouts.main')

@section('title', 'Редактирование новости')

@section('content')
    <h1>Редактирование новости</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Адрес формы содержит ID статьи, чтобы обновить конкретную запись. --}}
    <form class="signin-form" action="{{ route('articles.update', $article->id) }}" method="POST">
        @csrf
        {{-- Форма отправляет POST, а поле _method указывает Laravel обработать его как PUT. --}}
        @method('PUT')
        <div class="form-group">
            <label for="name">Заголовок</label>
            <input type="text" id="name" name="name" value="{{ old('name', $article->name) }}">
        </div>
        <div class="form-group">
            <label for="date">Дата</label>
            <input type="date" id="date" name="date" value="{{ old('date', $article->date) }}">
        </div>
        <div class="form-group">
            <label for="preview_image">Файл превью-изображения</label>
            <input type="text" id="preview_image" name="preview_image" value="{{ old('preview_image', $article->preview_image) }}">
        </div>
        <div class="form-group">
            <label for="full_image">Файл полного изображения</label>
            <input type="text" id="full_image" name="full_image" value="{{ old('full_image', $article->full_image) }}">
        </div>
        <div class="form-group">
            <label for="shortDesc">Краткое описание</label>
            <input type="text" id="shortDesc" name="shortDesc" value="{{ old('shortDesc', $article->shortDesc) }}">
        </div>
        <div class="form-group">
            <label for="desc">Полное описание</label>
            <textarea id="desc" name="desc" rows="6" style="width: 100%;">{{ old('desc', $article->desc) }}</textarea>
        </div>
        <button type="submit">Обновить</button>
    </form>
@endsection
