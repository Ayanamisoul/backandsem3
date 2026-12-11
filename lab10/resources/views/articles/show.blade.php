@extends('layouts.main')

@section('title', $article->name)

@section('content')
    <h1>{{ $article->name }}</h1>
    <p><em>{{ $article->date }}</em></p>

    @if ($article->full_image)
        <img src="{{ asset('images/' . $article->full_image) }}" alt="{{ $article->name }}" style="max-width: 500px;">
    @endif

    <h2>Краткое описание</h2>
    <p>{{ $article->shortDesc }}</p>

    <h2>Полное описание</h2>
    <p>{{ $article->desc }}</p>

    {{-- Комментарии: только прошедшие модерацию --}}
    <h2>Комментарии ({{ $article->comments()->where('confirmed', true)->count() }})</h2>

    @auth
        <form class="signin-form" action="{{ route('comments.store', $article->id) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="body">Новый комментарий</label>
                <textarea id="body" name="body" rows="3" style="width: 100%;">{{ old('body') }}</textarea>
            </div>
            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <button type="submit">Добавить комментарий</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Войдите</a>, чтобы оставить комментарий.</p>
    @endauth

    @if (session('status'))
        <div class="success">{{ session('status') }}</div>
    @endif

    <div class="comments">
        @forelse ($article->comments()->where('confirmed', true)->get() as $comment)
            <div class="comment">
                <strong>{{ $comment->user->name }}</strong>
                <span class="comment-date">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                <p>{{ $comment->body }}</p>

                @can('delete', $comment)
                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Удалить</button>
                    </form>
                @endcan
            </div>
        @empty
            <p>Комментариев пока нет.</p>
        @endforelse
    </div>

    <p><a href="{{ route('articles.index') }}">&larr; Назад к списку новостей</a></p>
@endsection
