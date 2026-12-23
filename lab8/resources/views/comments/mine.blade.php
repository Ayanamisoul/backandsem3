{{-- Показывает комментарии вошедшего пользователя, ссылки на статьи и доступные действия. --}}
@extends('layouts.main')

@section('title', 'Мои комментарии')

@section('content')
    <h1>Мои комментарии</h1>

    @if (session('status'))
        <p class="success" role="status">{{ session('status') }}</p>
    @endif

    {{-- В личном списке собраны комментарии пользователя к разным статьям. --}}
    @forelse ($comments as $comment)
        <div class="comment">
            <a href="{{ route('articles.show', $comment->article_id) }}">{{ $comment->article->name }}</a>
            <time class="comment-date" datetime="{{ $comment->created_at->toAtomString() }}">{{ $comment->created_at->format('d.m.Y H:i') }}</time>
            <p>{{ $comment->body }}</p>
            @include('comments.actions', ['returnToMine' => true])
        </div>
    @empty
        <p>У вас пока нет комментариев.</p>
    @endforelse

    {{-- При переходе на другую страницу списка сохраняется фильтр по текущему владельцу. --}}
    {{ $comments->links() }}
@endsection
