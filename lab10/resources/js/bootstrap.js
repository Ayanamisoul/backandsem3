// Подключает Axios и настраивает заголовок X-Requested-With для запросов из браузера.
import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
