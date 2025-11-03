<x-layouts.cliente title="Checkout - Paso 1">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold mb-4">Confirmar Pedido</h1>

            <div x-data="{
                token: null,
                error: '',
                isLoading: true,
                config: null,

                init() {
                    this.token = localStorage.getItem('token');
                    if (!this.token) {
                        window.location.href = '/login?redirect=/checkout/step1';
                        return;
                    }
                    this.validarCheckout();
                },

                async validarCheckout() {
                    this.isLoading = true;
                    this.error = '';

                    const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');

                    if (carrito.length === 0) {
                        this.error = 'Tu carrito está vacío.';
                        this.isLoading = false;
                        return;
                    }

                    try {
                        const response = await axios.post('/api/pedido/dry-run', 
                            { items: carrito },
                            {
                                headers: {
                                    'Authorization': `Bearer ${this.token}`
                                }
                            }
                        );

                        console.log('Respuesta dry-run:', response.data);
                        this.config = response.data.config;

                    } catch (err) {
                        console.error('Error en dry-run:', err);
                        if (err.response) {
                            if (err.response.status === 401) {
                                localStorage.removeItem('token');
                                window.location.href = '/login?redirect=/checkout/step1';
                            } else if (err.response.status === 422) {
                                this.error = 'Error de validación: ' + JSON.stringify(err.response.data.errors);
                            } else if (err.response.data.bloqueado) {
                                this.error = 'Tu cuenta ha sido bloqueada para este negocio.';
                            } else {
                                this.error = 'No se pudo validar tu pedido: ' + (err.response.data.message || 'Error desconocido');
                            }
                        } else {
                            this.error = 'Error de conexión. Inténtalo de nuevo.';
                        }
                    } finally {
                        this.isLoading = false;
                    }
                }
            }">

                <!-- Loading State -->
                <template x-if="isLoading">
                    <div class="text-center p-5 card shadow-sm">
                        <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p class="mt-3">Validando tu pedido...</p>
                    </div>
                </template>

                <!-- Error State -->
                <template x-if="error && !isLoading">
                    <div class="alert alert-danger" role="alert">
                        <h4 class="alert-heading">Error</h4>
                        <p x-text="error"></p>
                        <hr>
                        <a href="/carrito" class="btn btn-primary">← Volver al Carrito</a>
                    </div>
                </template>

                <!-- Success State -->
                <template x-if="!isLoading && !error && config">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="h3 fw-bold mb-4">¿Cómo quieres tu pedido?</h2>

                            <div class="list-group">
                                <template x-if="config.permite_delivery">
                                    <a href="/checkout/step2-delivery" 
                                       class="list-group-item list-group-item-action p-4">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h5 class="mb-1 fw-bold fs-4">🚗 Quiero Delivery</h5>
                                        </div>
                                        <p class="mb-1">Te lo llevamos a donde estés.</p>
                                    </a>
                                </template>

                                <template x-if="config.permite_pickup">
                                    <a href="/checkout/step2-pickup" 
                                       class="list-group-item list-group-item-action p-4">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h5 class="mb-1 fw-bold fs-4">🛍️ Yo Retiro en Tienda</h5>
                                        </div>
                                        <p class="mb-1" x-text="`Retira en: ${config.direccion_negocio}`"></p>
                                    </a>
                                </template>

                                <template x-if="!config.permite_delivery && !config.permite_pickup">
                                    <div class="alert alert-warning">
                                        Este negocio no tiene métodos de entrega activos en este momento.
                                    </div>
                                </template>
                            </div>

                            <a href="/carrito" class="btn btn-outline-secondary mt-4">← Volver al Carrito</a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</x-layouts.cliente>