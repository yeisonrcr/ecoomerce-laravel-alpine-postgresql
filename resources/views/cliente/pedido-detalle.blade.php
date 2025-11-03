<x-layouts.cliente title="Detalle del Pedido">
    <div x-data="{
        pedido: null,
        isLoading: true,
        error: '',
        token: null,
        pedidoId: {{ $id }},
        
        init() {
            this.token = localStorage.getItem('token');
            if (!this.token) {
                window.location.href = '/login?redirect=' + window.location.pathname;
                return;
            }
            this.cargarDetallePedido();
        },
        
        async cargarDetallePedido() {
            this.isLoading = true;
            this.error = '';
            try {
                const response = await axios.get(`/api/pedidos/${this.pedidoId}`, {
                    headers: { 'Authorization': `Bearer ${this.token}` }
                });
                this.pedido = response.data;
                console.log('Pedido cargado:', this.pedido);
            } catch (err) {
                if (err.response?.status === 404) {
                    this.error = 'Pedido no encontrado o no tienes permiso para verlo.';
                } else if (err.response?.status === 500) {
                    this.error = 'Error en el servidor. Por favor, intenta de nuevo más tarde.';
                } else {
                    this.error = 'No se pudo cargar el pedido. Intenta de nuevo.';
                }
                console.error('Error completo:', err);
                console.error('Response data:', err.response?.data);
            } finally {
                this.isLoading = false;
            }
        }
    }">
        <!-- Loading State -->
        <template x-if="isLoading">
            <div class="text-center p-5">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <p class="mt-2">Cargando pedido...</p>
            </div>
        </template>

        <!-- Error State -->
        <template x-if="error && !isLoading">
            <div class="alert alert-danger" role="alert">
                <h4 class="alert-heading">Error</h4>
                <p x-text="error"></p>
                <hr>
                <a href="/mis-pedidos" class="btn btn-primary">← Volver a Mis Pedidos</a>
            </div>
        </template>
        
        <!-- Content (solo se renderiza cuando pedido existe) -->
        <template x-if="!isLoading && pedido && !error">
            <div class="row g-5">
                <!-- Columna Izquierda -->
                <div class="col-lg-7">
                    <a href="/mis-pedidos" class="btn btn-outline-secondary btn-sm mb-3">← Volver a Mis Pedidos</a>
                    
                    <h1 class="display-5 fw-bold mb-1" x-text="`Pedido #${pedido.numero}`"></h1>
                    <p class="fs-4 text-muted" x-text="pedido.tipo === 'pickup' ? '🛍️ Retiro en Tienda' : '🚗 Delivery'"></p>

                    <h2 class="h4 fw-bold mt-5 mb-3">Estado del Pedido</h2>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <span class="badge bg-success rounded-pill fs-6 p-2">✓ Pedido Realizado</span>
                            <span class="ms-2 text-muted" x-text="new Date(pedido.tiempo_entrada).toLocaleString('es-CR')"></span>
                        </li>
                        <template x-if="pedido.estado === 'pendiente'">
                            <li class="mb-3">
                                <span class="badge bg-warning text-dark rounded-pill fs-6 p-2">⏳ Esperando Aceptación...</span>
                            </li>
                        </template>
                        <template x-if="pedido.estado === 'aceptado' || pedido.estado === 'preparando' || pedido.estado === 'en_camino' || pedido.estado === 'entregado' || pedido.estado === 'completado'">
                            <li class="mb-3">
                                <span class="badge bg-info rounded-pill fs-6 p-2">✓ Aceptado</span>
                                <span class="ms-2 text-muted" x-text="pedido.tiempo_aceptado ? new Date(pedido.tiempo_aceptado).toLocaleString('es-CR') : ''"></span>
                            </li>
                        </template>
                        <template x-if="pedido.estado === 'preparando' || pedido.estado === 'en_camino' || pedido.estado === 'entregado' || pedido.estado === 'completado'">
                            <li class="mb-3">
                                <span class="badge bg-primary rounded-pill fs-6 p-2">👨‍🍳 En Preparación</span>
                                <span class="ms-2 text-muted" x-text="pedido.tiempo_preparado ? new Date(pedido.tiempo_preparado).toLocaleString('es-CR') : ''"></span>
                            </li>
                        </template>
                        <template x-if="pedido.tipo === 'delivery' && (pedido.estado === 'en_camino' || pedido.estado === 'entregado' || pedido.estado === 'completado')">
                            <li class="mb-3">
                                <span class="badge bg-info rounded-pill fs-6 p-2">🚗 En Camino</span>
                                <span class="ms-2 text-muted" x-text="pedido.tiempo_en_camino ? new Date(pedido.tiempo_en_camino).toLocaleString('es-CR') : ''"></span>
                            </li>
                        </template>
                        <template x-if="pedido.estado === 'entregado' || pedido.estado === 'completado'">
                            <li class="mb-3">
                                <span class="badge bg-success rounded-pill fs-6 p-2">✅ Entregado</span>
                                <span class="ms-2 text-muted" x-text="pedido.tiempo_entregado ? new Date(pedido.tiempo_entregado).toLocaleString('es-CR') : ''"></span>
                            </li>
                        </template>
                        <template x-if="pedido.estado === 'cancelado'">
                            <li class="mb-3">
                                <span class="badge bg-danger rounded-pill fs-6 p-2">❌ Cancelado</span>
                            </li>
                        </template>
                        <template x-if="pedido.estado === 'rechazado'">
                            <li class="mb-3">
                                <span class="badge bg-danger rounded-pill fs-6 p-2">❌ Rechazado</span>
                            </li>
                        </template>
                    </ul>

                    <h2 class="h4 fw-bold mt-5 mb-3">Items en tu Pedido</h2>
                    <ul class="list-group list-group-flush">
                        <template x-for="item in pedido.items" :key="item.id">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <span x-text="item.cantidad" class="fw-bold"></span>
                                    <span class="mx-1">x</span>
                                    <span x-text="item.nombre_snapshot"></span>
                                </div>
                                <span class="fw-bold" x-text="`₡${(item.precio_snapshot * item.cantidad).toLocaleString('es-CR')}`"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                <!-- Columna Derecha -->
                <div class="col-lg-5">
                    <div class="card shadow-sm border-0 sticky-top" style="top: 100px;">
                        <div class="card-body p-4">
                            <h4 class="card-title fw-bold mb-4">Resumen de Pago</h4>
                            
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <span>Subtotal:</span>
                                    <span x-text="`₡${parseFloat(pedido.total_original).toLocaleString('es-CR')}`"></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <span>Descuento:</span>
                                    <span x-text="`- ₡${parseFloat(pedido.descuento_aplicado || 0).toLocaleString('es-CR')}`"></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between px-0 fs-5 fw-bold">
                                    <span>Total Pagado:</span>
                                    <span x-text="`₡${parseFloat(pedido.total_final).toLocaleString('es-CR')}`"></span>
                                </li>
                            </ul>

                            <hr class="my-4">
                            
                            <h5 class="fw-bold mb-3">Detalles Adicionales</h5>
                            <p class="mb-1">
                                <span class="fw-semibold">Método de Pago:</span>
                                <span class="text-capitalize" x-text="pedido.metodo_pago"></span>
                            </p>
                            <p class="mb-1">
                                <span class="fw-semibold">Teléfono:</span>
                                <span x-text="pedido.telefono_cliente || 'No especificado'"></span>
                            </p>
                            <template x-if="pedido.tipo === 'delivery'">
                                <p class="mb-1">
                                    <span class="fw-semibold">Dirección:</span>
                                    <span x-text="pedido.descripcion_ubicacion || 'No especificada'"></span>
                                </p>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-layouts.cliente>