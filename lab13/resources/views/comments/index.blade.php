@extends('layouts.main')

@section('title', 'Модерация комментариев')

@section('content')
    <h1>Комментарии, ожидающие модерации ({{ $comments->count() }})</h1>

    @forelse ($comments as $comment)
        <div class="comment">
            <strong>{{ $comment->user->name }}</strong>
            <span class="comment-date">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
            <p>К статье: <a href="{{ route('articles.show', $comment->article_id) }}">{{ $comment->article->name }}</a></p>
            <p>{{ $comment->body }}</p>

            <div style="display: flex; gap: 10px;">
                <form action="{{ route('comments.accept', $comment->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-accept">Принять</button>
                </form>
                <form action="{{ route('comments.reject', $comment->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-danger">Отклонить</button>
                </form>
            </div>
        </div>
    @empty
        <p>Нет комментариев, ожидающих модерации.</p>
    @endforelse
@endsection
