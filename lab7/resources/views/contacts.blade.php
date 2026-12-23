{{-- Выводит страницу «Контакты» и перебирает массив, который передаёт маршрут. --}}
@extends('layouts.main')

@section('title', 'Контакты')

@section('content')
    <h1>Контакты</h1>
    <ul>
        {{-- Все строки выводятся из массива маршрута. Добавление контакта не требует новой строки HTML вручную. --}}
        @foreach($contacts as $contact)
            <li><strong>{{ $contact['name'] }}</strong>: {{ $contact['value'] }}</li>
        @endforeach
    </ul>
@endsection