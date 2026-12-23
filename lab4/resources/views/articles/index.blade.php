{{-- Показывает новости из базы. Заголовок и превью ведут в карточку статьи. --}}
@extends('layouts.main')

@section('title', 'Новости')

@section('content')
    <h1>Список новостей</h1>
    <table class="articles-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Дата</th>
                <th>Изображение</th>
                <th>Заголовок</th>
                <th>Краткое описание</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $article)
                <tr>
                    <td>{{ $article->id }}</td>
                    <td>{{ $article->date }}</td>
                    <td>
                        <a href="{{ route('articles.show', $article) }}">
                            <img src="{{ asset('images/' . $article->preview_image) }}" alt="{{ $article->name }}" width="150">
                        </a>
                    </td>
                    <td><a href="{{ route('articles.show', $article) }}">{{ $article->name }}</a></td>
                    <td>{{ $article->shortDesc }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        Новостей пока нет.
                        @if (app()->isLocal())
                            Для загрузки учебных данных выполните <code>php artisan db:seed</code>.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
