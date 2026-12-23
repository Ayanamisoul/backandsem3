{{-- Формирует HTML-письмо с названием, датой, описанием и ссылкой на опубликованную статью. --}}
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая статья</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
    <h1 style="color: #333;">Добавлена новая статья</h1>

    <h2 style="color: #555;">{{ $article->name }}</h2>
    <p><em>{{ $article->date }}</em></p>

    <h3>Краткое описание</h3>
    <p>{{ $article->shortDesc }}</p>

    <p>Статья добавлена модератором на сайт. Проверьте список новостей:
        <a href="{{ url('/articles/' . $article->id) }}">{{ url('/articles/' . $article->id) }}</a>
    </p>
</body>
</html>
