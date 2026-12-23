{{-- Показывает непрочитанные уведомления и отправляет POST для открытия выбранного. --}}
@php
    $notifications = auth()->user()->unreadNotifications()->get();
@endphp

<li>
    <details class="notification-menu">
        {{-- Число рядом с названием равно количеству непрочитанных записей. --}}
        <summary>Уведомления ({{ $notifications->count() }})</summary>
        <div class="notification-panel">
            {{-- Клик отправляет POST, потому что открытие уведомления отмечает его прочитанным. --}}
            @forelse ($notifications as $notification)
                <form method="POST" action="{{ route('notifications.open', $notification->id) }}">
                    @csrf
                    <button type="submit">{{ $notification->data['name'] }}</button>
                </form>
            @empty
                <p>Нет непрочитанных уведомлений.</p>
            @endforelse
        </div>
    </details>
</li>
