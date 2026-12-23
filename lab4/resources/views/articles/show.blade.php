{{-- Показывает название, дату, полный текст статьи и ссылку на изображение в исходном размере. --}}
@extends('layouts.main')

@section('title', $article->name)

@section('content')
    <h1>{{ $article->name }}</h1>
    <p><em>{{ $article->date }}</em></p>

    @if ($article->full_image)
        {{-- По клику можно открыть изображение в исходном размере. --}}
        <a href="{{ asset('images/' . $article->full_image) }}">
            <img src="{{ asset('images/' . $article->full_image) }}" alt="{{ $article->name }}" style="max-width: min(100%, 500px);">
        </a>
    @endif

    <h2>Краткое описание</h2>
    <p>{{ $article->shortDesc }}</p>

    <h2>Полное описание</h2>
    <p>{{ $article->desc }}</p>

    <p><a href="{{ route('articles') }}">&larr; Назад к списку новостей</a></p>
@endsection
