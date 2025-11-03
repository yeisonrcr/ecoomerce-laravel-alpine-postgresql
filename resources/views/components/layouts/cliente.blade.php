<!DOCTYPE html>
<html lang="es" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>{{ $title ?? 'Bienvenido' }} - {{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/cliente.css'])
    
    <style>
        #client-loader {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #ffffff; /* Fondo blanco */
            z-index: 99999;
            transition: opacity 0.5s ease; /* Transición de salida */
        }
        
        #client-loader .spinner-border {
            width: 3rem;
            height: 3rem;
            color: #0d6efd; /* Color primario de Bootstrap */
        }

        /* Clase que usará JS para ocultar el loader */
        #client-loader.fade-out {
            opacity: 0;
        }
    </style>
</head>

<body class="d-flex flex-column h-100" x-data="{
    carrito: [],
    total: 0,
    isLoggedIn: false,

    init() {
        // Carga el carrito guardado al iniciar
        this.cargarDesdeLocalStorage();
        // Comprueba si hay un token
        this.isLoggedIn = localStorage.getItem('token') !== null;
        
        // Escucha el evento 'agregar-item' disparado desde 'menu.blade.php'
        window.addEventListener('agregar-item', (event) => {
            this.agregarItem(event.detail);
        });

        // 4. OCULTAR EL LOADER
        // Llama a la función para ocultar el spinner una vez Alpine esté listo.
        this.hideLoader();
    },

    // --- Funciones del Carrito ---

    agregarItem(item) {
        const itemExistente = this.carrito.find(i => i.id === item.id);
        if (itemExistente) {
            itemExistente.cantidad += item.cantidad; // Aumenta cantidad
        } else {
            this.carrito.push({ ...item }); // Añade nuevo item
        }
        this.guardarEnLocalStorage();
        this.actualizarTotal();
    },

    actualizarTotal() {
        this.total = this.carrito.reduce((acc, item) => acc + (item.precio * item.cantidad), 0);
    },

    guardarEnLocalStorage() {
        localStorage.setItem('carrito', JSON.stringify(this.carrito));
    },

    cargarDesdeLocalStorage() {
        this.carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
        this.actualizarTotal();
    },

    // --- Funciones de Autenticación ---

    async logout() {
        const token = localStorage.getItem('token');
        if (token) {
            try {
                // Intenta notificar a la API que el token se está revocando
                await axios.post('/api/logout', {}, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
            } catch (e) {
                console.warn('Fallo al revocar token en backend, cerrando sesión localmente.');
            }
        }
        // Limpia el almacenamiento local
        localStorage.removeItem('token');
        localStorage.removeItem('user');
        localStorage.removeItem('checkoutData');
        this.isLoggedIn = false;
        window.location.href = '/login'; // Redirige al login
    },

    // --- Función del Loader ---
    
    hideLoader() {
        const loader = document.getElementById('client-loader');
        if (loader) {
            loader.classList.add('fade-out');
            // Elimina el loader del DOM después de la transición
            setTimeout(() => {
                loader.remove();
            }, 500); // 500ms (coincide con 'transition: opacity 0.5s')
        }
    }
}">

    <div id="client-loader">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
    </div>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold" href="/">Logo Negocio</a>
                
                <div class="d-flex align-items-center">
                    <a href="/carrito" class="btn btn-light position-relative me-2">
                        <i class="bi bi-cart"></i> 
                        <span x-show="carrito.length > 0"
                              class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary"
                              x-text="carrito.length">
                        </span>
                    </a>

                    <div x-show="!isLoggedIn">
                        <a href="/login" class="btn btn-outline-primary">Ingresar</a>
                    </div>
                    
                    <div x-show="isLoggedIn" class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/perfil">Mi Perfil</a></li>
                            <li><a class="dropdown-item" href="/mis-pedidos">Mis Pedidos</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><button class="dropdown-item text-danger" @click="logout()">Cerrar Sesión</button></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-shrink-0">
        <div class="container my-4">
            {{ $slot }}
        </div>
    </main>

    <footer class="footer mt-auto py-3 bg-dark text-white">
        <div class="container text-center">
            <span>© {{ date('Y') }} - Todos los derechos reservados. Powered by EcomyCR</span>
        </div>
    </footer>

    @vite(['resources/js/cliente.js'])
    
</body>
</html>