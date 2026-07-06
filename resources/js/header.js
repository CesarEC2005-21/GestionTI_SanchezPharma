import './function-header/auth';
import './function-header/carrusel-custom';
import './function-header/scroll-handler';
import './function-header/side-menu';
import './function-header/cart';
import { initProductSearch } from './function-header/productSearch';

document.addEventListener('DOMContentLoaded', function() {
    initProductSearch();
    // Otras inicializaciones...
});