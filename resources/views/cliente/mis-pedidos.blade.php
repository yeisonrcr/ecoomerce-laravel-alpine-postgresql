<x-layouts.cliente title="Mis Pedidos">

    <div x-data="{
        pedidos: [],
        isLoading: true,
        error: '',
        token: localStorage.getItem('token'),

        init() {
            // Redirigir si no hay token
            if (!this.token) {
                window.location.href = '/login?redirect=/mis-pedidos';
                return;
            }
            this.cargarPedidos();
        },

        async cargarPedidos() {
            this.isLoading = true;
            this.error = '';

            try {
                const response = await axios.get('/api/pedidos', {
                    headers: {
                        'Authorization': `Bearer ${this.token}`,
                        'Accept': 'application/json'
                    }
                });
                this.pedidos = response.data; // La API devuelve un array de pedidos
            } catch (err) {
                console.error('Error cargando pedidos:', err);
                if (err.response && err.response.status === 401) {
                    this.error = 'Tu sesión ha expirado. Por favor, inicia sesión de nuevo.';
                    localStorage.removeItem('token');
                    localStorage.removeItem('user');
                } else {
                    this.error = 'No se pudieron cargar tus pedidos.';
                }
            } finally {
                this.isLoading = false;
            }
        },

        // --- Funciones de Ayuda (Helpers) ---

        // Formatea el estado para que sea legible
        getEstadoTexto(estado) {
            const mapa = {
                'entrante': 'Pendiente',
                'preparando': 'En Preparación',
                'preparado': 'Listo',
                'en_camino': 'En Camino',
                'entregado': 'Entregado',
                'cancelado': 'Cancelado'
            };
            return mapa[estado] || estado;
        },

        // Devuelve un color de Bootstrap para el badge de estado
        getEstadoColor(estado) {
            const mapa = {
                'entrante': 'warning',
                'preparando': 'info',
                'preparado': 'primary',
                'en_camino': 'info',
                'entregado': 'success',
                'cancelado': 'danger'
            };
            return mapa[estado] || 'secondary';
        },

        // Formatea la fecha
        formatFecha(fechaISO) {
            return new Date(fechaISO).toLocaleString('es-CR');
        },

        // Formatea la moneda
        formatMoneda(valor) {
            return `₡${parseFloat(valor).toLocaleString('es-CR')}`;
        }
    }">

        <h1 class="display-5 fw-bold mb-4">Mis Pedidos</h1>

        <div x-show="isLoading" class="text-center p-5">
            <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <p class="mt-3">Cargando tu historial...</p>
        </div>

        <div x-show="error" class="alert alert-danger" x-text="error"></div>

        <div x-show="!isLoading && !error">
            
            <template x-if="pedidos.length === 0">
                <div class="text-center p-5 border rounded-3 bg-light">
                    <i class="bi bi-box-seam" style="font-size: 3rem;"></i>
                    <h3 class="mt-3">Aún no tienes pedidos</h3>
                    <p class="lead text-muted">Parece que no has ordenado nada todavía.</p>
                    <a href="/" class="btn btn-primary btn-lg mt-3">
                        <i class="bi bi-book-fill"></i> Ver el Menú
                    </a>
                </div>
            </template>

            <div class="list-group">
                <template x-for="pedido in pedidos" :key="pedido.id">
                    <a :href="`/mis-pedidos/${pedido.id}`" class="list-group-item list-group-item-action p-4">
                        <div class="d-flex w-100 justify-content-between">
                            <div>
                                <h5 class="mb-1 fw-bold">Pedido #<span x-text="pedido.numero"></span></h5>
                                <p class="mb-1 text-muted" x-text="formatFecha(pedido.created_at)"></p>
                                <span class="badge rounded-pill" 
                                      :class="`bg-${getEstadoColor(pedido.estado)}-subtle text-${getEstadoColor(pedido.estado)}-emphasis`"
                                      x-text="getEstadoTexto(pedido.estado)">
                                </span>
                            </div>
                            <div class="text-end">
                                <h4 class="fw-bold mb-1" x-text="formatMoneda(pedido.total_final)"></h4>
                                <small class="text-capitalize text-muted" x-text="pedido.tipo"></small>
                            </div>
                        </div>
                    </a>
                </template>
            </div>

        </div>

    </div>
</x-layouts.cliente>