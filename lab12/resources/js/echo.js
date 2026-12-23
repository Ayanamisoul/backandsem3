// Создаёт клиент Laravel Echo для приёма событий Pusher по публичному ключу и кластеру.
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// В браузер попадает публичный ключ. Секрет Pusher используется только сервером.
const key = import.meta.env.VITE_PUSHER_APP_KEY;

// В локальном режиме с логом приложение может работать без подключения к Pusher.
if (key) {
    window.Pusher = Pusher;
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key,
        cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
        forceTLS: true,
    });
}
