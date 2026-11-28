import Alpine from 'alpinejs';
import { initTheme } from './theme';

window.Alpine = Alpine;

initTheme();

/**
 * Echo disponibiliza os canais WebSocket (Reverb) usados na sinalização WebRTC.
 */
import './echo';

import './calls';

import './navbar-scroll-state';

import './chapter-rail';

import './landing';

Alpine.start();
