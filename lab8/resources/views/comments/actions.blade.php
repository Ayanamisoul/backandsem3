{{-- Показывает кнопки изменения и удаления комментария по результату проверки прав. --}}
{{-- Кнопки отображаются по политике. Контроллер независимо проверяет запрос. --}}
@canany(['update', 'delete'], $comment)
    <div class="comment-actions">
        @can('update', $comment)
            <a href="{{ route('comments.edit', $comment) }}" class="btn">Редактировать</a>
        @endcan
        @can('delete', $comment)
            <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                @csrf
                @method('DELETE')
                @if ($returnToMine ?? false)
                    <input type="hidden" name="from" value="mine">
                @endif
                <button type="submit" class="btn-danger">Удалить</button>
            </form>
        @endcan
    </div>
@endcanany
