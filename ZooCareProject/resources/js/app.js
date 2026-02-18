import './bootstrap';
import '../css/app.css';
import '@fortawesome/fontawesome-free';
import flatpickr from 'flatpickr';
import flatpickr from 'flatpickr';

window.flatpickr = flatpickr;

import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();