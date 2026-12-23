// Запускает браузерные зависимости, подключает Echo и монтирует Vue-баннер в контейнере #app.
import './bootstrap';

import { createApp } from 'vue';
import App from './components/App.vue';

import './echo';

// Vue управляет баннером в контейнере #app. Остальную страницу рендерит Blade.
const app = createApp(App);

app.mount('#app');
