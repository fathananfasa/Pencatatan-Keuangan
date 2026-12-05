

import Alpine from 'alpinejs';
import './voice';
import { renderCharts } from './charts';

document.addEventListener('DOMContentLoaded', renderCharts);

window.Alpine = Alpine;

Alpine.start();
