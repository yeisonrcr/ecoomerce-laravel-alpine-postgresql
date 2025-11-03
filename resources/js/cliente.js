// ***** PASO 1: Importar Axios PRIMERO *****
import axios from 'axios';
window.axios = axios;

// ***** PASO 3: Importar Bootstrap (CSS y JS) *****
// Importamos el CSS de Bootstrap
import 'bootstrap/dist/css/bootstrap.min.css';
// Importamos el JS de Bootstrap (que incluye Popper)
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap; // Lo hacemos global para los modales

// ***** PASO 4: Importar e iniciar Alpine AL FINAL *****
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();