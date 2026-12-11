import './bootstrap';

import { createApp } from 'vue';
import App from './components/App.vue';

import './echo';

// Vue управляет баннером в контейнере #app. Остальную страницу рендерит Blade.
const app = createApp(App);

app.mount('#app');
