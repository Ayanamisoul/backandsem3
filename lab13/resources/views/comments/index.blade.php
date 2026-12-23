{{-- Выводит очередь модерации, кнопки принятия и отклонения и версию текста в форме. --}}
@extends('layouts.main')

@section('title', 'Модерация комментариев')

@section('content')
    <h1>Комментарии, ожидающие модерации ({{ $comments->count() }})</h1>

    @if (session('status'))
        <p class="success" role="status">{{ session('status') }}</p>
    @endif

    {{-- В обе формы передаём версию текста. Старое решение не применяется к изменённому комментарию. --}}
    @forelse ($comments as $comment)
        <div class="comment">
            <strong>{{ $comment->user->name }}</strong>
            <span class="comment-date">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
            <p>К статье: <a href="{{ route('articles.show', $comment->article_id) }}">{{ $comment->article->name }}</a></p>
            <p>{{ $comment->body }}</p>

            <div class="comment-actions">
                @can('update', $comment)
                    <a href="{{ route('comments.edit', $comment) }}" class="btn">Редактировать</a>
                @endcan
                <form action="{{ route('comments.accept', $comment->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="revision" value="{{ hash('sha256', $comment->body) }}">
                    <button type="submit" class="btn-accept">Принять</button>
                </form>
                <form action="{{ route('comments.reject', $comment->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="revision" value="{{ hash('sha256', $comment->body) }}">
                    <button type="submit" class="btn-danger">Отклонить</button>
                </form>
            </div>
        </div>
    @empty
        <p>Нет комментариев, ожидающих модерации.</p>
    @endforelse
@endsection
