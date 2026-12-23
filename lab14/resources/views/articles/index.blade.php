{{-- Показывает карточки, пагинацию, разрешённые действия и сообщения после перехода из уведомления. --}}
@extends('layouts.main')

@section('title', 'Новости')

@section('content')
    <h1>Список новостей</h1>
    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    @can('create', App\Models\Article::class)
        <a class="btn" href="{{ route('articles.create') }}">Создать новость</a>
    @else
        <p>
            Управлять новостями может модератор.
            @guest
                <a href="{{ route('login') }}">Войти для управления новостями</a>
            @endguest
        </p>
    @endcan

    <table class="articles-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Дата</th>
                <th>Изображение</th>
                <th>Заголовок</th>
                <th>Краткое описание</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $article)
                <tr>
                    <td>{{ $article->id }}</td>
                    <td>{{ $article->date }}</td>
                    <td>
                        @if ($article->preview_image)
                            <a href="{{ route('articles.show', $article) }}">
                                <img src="{{ asset('images/' . $article->preview_image) }}" alt="{{ $article->name }}" width="150">
                            </a>
                        @endif
                    </td>
                    <td><a href="{{ route('articles.show', $article->id) }}">{{ $article->name }}</a></td>
                    <td>{{ $article->shortDesc }}</td>
                    <td>
                        @can('update', $article)
                            <a href="{{ route('articles.edit', $article->id) }}">Редактировать</a>
                        @endcan
                        @can('delete', $article)
                            <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="margin-top: 5px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger" onclick="return confirm('Удалить новость?')">Удалить</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        Новостей пока нет.
                        @if (app()->isLocal())
                            Для загрузки учебных данных выполните <code>php artisan db:seed</code>.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Пагинация --}}
    {{-- Здесь Laravel собирает ссылки с номером страницы из объекта пагинации. --}}
    {{ $articles->links() }}
@endsection
