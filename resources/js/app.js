import './bootstrap';
import '../css/app.css';
import '@fortawesome/fontawesome-free';

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();