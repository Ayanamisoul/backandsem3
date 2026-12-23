{{-- Показывает страницу «Доступ запрещён» и сообщение о причине отказа. --}}
@extends('layouts.main')

@section('title', 'Доступ запрещён')

@section('content')
    <h1>403 — Доступ запрещён</h1>

    <div class="errors">
        @if (isset($exception) && $exception->getMessage())
            <p>{{ $exception->getMessage() }}</p>
        @else
            <p>У вас недостаточно прав для выполнения этого действия.</p>
        @endif
    </div>

    <a class="btn" href="{{ route('home') }}">На главную</a>
@endsection
