{{-- Показывает форму изменения комментария и отправляет текст методом PATCH. --}}
@extends('layouts.main')

@section('title', 'Редактировать комментарий')

@section('content')
    <h1>Редактировать комментарий</h1>
    <p><a href="{{ route('articles.show', $comment->article_id) }}">{{ $comment->article->name }}</a></p>

    <form class="signin-form" action="{{ route('comments.update', $comment) }}" method="POST">
        @csrf
        {{-- PATCH меняет текст существующего комментария. CSRF относится к веб-сессии. --}}
        @method('PATCH')
        <div class="form-group">
            <label for="body">Текст комментария</label>
            <textarea id="body" name="body" rows="5" required style="width: 100%;">{{ old('body', $comment->body) }}</textarea>
            @error('body')
                <p class="errors">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit">Сохранить</button>
    </form>
@endsection
