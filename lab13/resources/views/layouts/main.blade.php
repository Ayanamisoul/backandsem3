{{-- Собирает общий макет с меню уведомлений и контейнером Vue для баннера о публикации. --}}
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Каждая страница может задать собственный заголовок вкладки через секцию title. --}}
    <title>@yield('title', 'Мой сайт')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        header {
            background-color: #333;
            color: #fff;
            padding: 15px 30px;
        }
        nav ul {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 12px 20px;
        }
        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
        }
        nav ul li a:hover { text-decoration: underline; }
        .notification-menu { position: relative; }
        .notification-menu summary { cursor: pointer; }
        .notification-panel {
            position: absolute;
            z-index: 1;
            width: min(230px, calc(100vw - 60px));
            max-height: 50vh;
            overflow: auto;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #fff;
            color: #222;
        }
        .notification-panel button {
            display: block;
            padding: 5px;
            text-align: left;
            cursor: pointer;
        }
        .notification-panel button:hover { text-decoration: underline; }
        @media (max-width: 700px) {
            .notification-panel { position: static; }
        }
        .signin-form {
            max-width: 400px;
            margin-top: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .signin-form button {
            padding: 10px 20px;
            background-color: #333;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .signin-form button:hover {
            background-color: #555;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            background-color: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .btn:hover {
            background-color: #555;
        }
        .btn-danger {
            padding: 4px 10px;
            background-color: #c0392b;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-danger:hover {
            background-color: #e74c3c;
        }
        .btn-accept {
            padding: 4px 10px;
            background-color: #27ae60;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-accept:hover {
            background-color: #2ecc71;
        }
        .pagination {
            display: flex;
            gap: 5px;
            margin-top: 20px;
        }
        .pagination a, .pagination span {
            padding: 5px 10px;
            border: 1px solid #ccc;
            text-decoration: none;
            color: #333;
        }
        .pagination span.currentPage {
            background-color: #333;
            color: #fff;
        }
        .errors {
            background-color: #fdd;
            border: 1px solid #f99;
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .success {
            background-color: #dfd;
            border: 1px solid #9c9;
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        nav ul li form {
            display: inline;
        }
        .nav-logout {
            background: none;
            border: none;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            padding: 0;
        }
        .nav-logout:hover {
            text-decoration: underline;
        }
        .errors ul {
            margin: 0;
            padding-left: 20px;
        }
        .articles-table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        .articles-table th,
        .articles-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
            vertical-align: top;
        }
        .articles-table th {
            background-color: #f4f4f4;
        }
        .articles-table img {
            display: block;
            max-width: 150px;
            height: auto;
        }
        .articles-table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        .articles-table th,
        .articles-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
            vertical-align: top;
        }
        .articles-table th {
            background-color: #f4f4f4;
        }
        .articles-table img {
            display: block;
            max-width: 150px;
            height: auto;
        }
        .comment {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px 15px;
            margin-bottom: 10px;
        }
        .comment-date {
            color: #777;
            font-size: 13px;
            margin-left: 10px;
        }
        .comment form {
            margin: 5px 0;
        }
        .comment-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
        }
        .comment-actions .btn, .comment .comment-actions form { margin: 0; }
        main { flex: 1; padding: 30px; }
        footer {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}">Главная</a></li>
                <li><a href="{{ route('about') }}">О нас</a></li>
                <li><a href="{{ route('contacts') }}">Контакты</a></li>
                @guest
                    <li><a href="{{ route('signin') }}">Регистрация</a></li>
                    <li><a href="{{ route('login') }}">Вход</a></li>
                @endguest
                @auth
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-logout">Выход</button>
                        </form>
                    </li>
                    <li><a href="{{ route('comments.mine') }}">Мои комментарии</a></li>
                @endauth
                @can('create', App\Models\Article::class)
                    <li><a href="{{ route('articles.create') }}">Создать новость</a></li>
                @endcan
                @auth
                    @include('notifications.menu')
                @endauth
                @can('moderate', App\Models\Comment::class)
                    <li><a href="{{ route('comments.index') }}">Модерация комментариев</a></li>
                @endcan
                <li><a href="{{ route('articles.index') }}">Новости (БД)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        {{-- Дочерняя страница подставляет сюда свою секцию content. Меню и подвал общие. --}}
        @yield('content')
    </main>

    {{-- Vue-компонент: пуш-уведомление о новой статье --}}
    <div id="app"></div>

    <footer>
        <p>Жарникова Мария Александровна, группа 251-321</p>
    </footer>
</body>
</html>