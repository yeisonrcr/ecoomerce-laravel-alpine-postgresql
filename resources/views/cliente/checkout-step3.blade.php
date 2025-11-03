<x-layouts.cliente title="Checkout - Confirmación Final">

    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <h1 class="display-5 fw-bold mb-4">Resumen Final</h1>

            <div x-data="{
                token: null,
                carrito: [],
                checkout: null,
                metodoPagoSeleccionado: '',
                metodosPagoDisponibles: [],
                total: 0,
                error: '',
                isLoading: false,

                init() {
                    this.token = localStorage.getItem('token');
                    if (!this.token) {
                        window.location.href = '/login?redirect=/checkout/step3';
                        return;
                    }

                    const carritoGuardado = localStorage.getItem('carrito') ?? '[]';
                    const checkoutGuardado = localStorage.getItem('checkoutData') ?? '{}';
                    
                    this.carrito = JSON.parse(carritoGuardado);
                    this.checkout = JSON.parse(checkoutGuardado);

                    if (this.carrito.length === 0 || !this.checkout.tipo) {
                        this.error = 'Faltan datos para continuar. Vuelve al carrito.';
                        return;
                    }
                    
                    this.total = this.carrito.reduce((acc, item) => acc + (item.precio * item.cantidad), 0);
                    
                    this.cargarConfiguracion();
                },

                async cargarConfiguracion() {
                    try {
                        const response = await axios.get('/api/configuracion', {
                            headers: { 'Authorization': `Bearer ${this.token}` }
                        });

                        // El backend ya devuelve el array correctamente
                        this.metodosPagoDisponibles = response.data.metodos_pago || [];
                        
                        // Seleccionamos el primero por defecto
                        if (this.metodosPagoDisponibles.length > 0) {
                            this.metodoPagoSeleccionado = this.metodosPagoDisponibles[0];
                        }
                    } catch (e) {
                        console.error('Error en cargarConfiguracion:', e);
                        this.error = 'No se pudo cargar la configuración de pago.';
                    }
                },






                async confirmarPedidoFinal() {
                    this.isLoading = true;
                    this.error = '';

                    if (this.metodoPagoSeleccionado === '') {
                        this.error = 'Debes seleccionar un método de pago.';
                        this.isLoading = false;
                        return;
                    }
                    
                    try {
                        const payload = {
                            ...this.checkout,
                            items: this.carrito,
                            metodo_pago: this.metodoPagoSeleccionado
                        };

                        const response = await axios.post('/api/pedido/crear', 
                            payload,
                            {
                                headers: { 'Authorization': `Bearer ${this.token}` }
                            }
                        );

                        localStorage.removeItem('carrito');
                        localStorage.removeItem('checkoutData');
                        
                        const pedidoId = response.data.pedido.id;
                        window.location.href = `/mis-pedidos/${pedidoId}?nuevo=true`;

                    } catch (err) {
                        this.error = 'Error al crear el pedido. Intenta de nuevo.';
                        console.error(err.response ? err.response.data : err);
                    } finally { 
                        this.isLoading = false;
                    }
                }
            }">
                
                <div x-show="error" class="alert alert-danger" x-text="error"></div>

                <div x-show="!error" class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">

                        <h2 class="h4 fw-bold mb-3">Método de Entrega</h2>
                        <div class="card bg-light border-0 mb-4">
                            <div class="card-body">
                                <template x-if="checkout">
                                    <div>
                                        <template x-if="checkout.tipo === 'pickup'">
                                            <div>
                                                <h5 class="fw-bold">🛍️ Retiro en Tienda</h5>
                                                <p class="mb-0">Teléfono: <span x-text="checkout.telefono"></span></p>
                                            </div>
                                        </template>
                                        <template x-if="checkout.tipo === 'delivery'">
                                            <div>
                                                <h5 class="fw-bold">🚗 Delivery</h5>
                                                <p class="mb-0">Teléfono: <span x-text="checkout.telefono"></span></p>
                                                <p class="mb-0">Ubicación: <span x-text="`${checkout.ubicacion_lat}, ${checkout.ubicacion_long}`"></span></p>
                                            </div>
                                        </template>
                                        <a href="/checkout/step1" class="float-end btn btn-link btn-sm">Cambiar</a>
                                    </div>
                                </template>
                            </div>
                        </div>
                        
                        <h2 class="h4 fw-bold mb-3">Tu Pedido</h2>
                        <ul class="list-group list-group-flush mb-4">
                            <template x-for="item in carrito" :key="item.id">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <span x-text="item.cantidad" class="fw-bold"></span>
                                        <span>x </span>
                                        <span x-text="item.nombre"></span>
                                    </div>
                                    <span x-text="`₡${(item.precio * item.cantidad).toLocaleString('es-CR')}`"></span>
                                </li>
                            </template>
                            <a href="/carrito" class="list-group-item list-group-item-action text-primary text-center">
                                Editar Pedido
                            </a>
                        </ul>

                        <h2 class="h4 fw-bold mb-3">Método de Pago</h2>
                        <div class="mb-4">
                            <!-- ✅ SOLUCIÓN: Usamos (metodo, index) y :key="index" -->
                            <template x-for="(metodo, index) in metodosPagoDisponibles" :key="index">
                                <div class="form-check fs-5">
                                    <input class="form-check-input" 
                                           type="radio" 
                                           name="metodoPago" 
                                           :id="`pago-${metodo}`"
                                           :value="metodo"
                                           x-model="metodoPagoSeleccionado">
                                    <label class="form-check-label text-capitalize" 
                                           :for="`pago-${metodo}`"
                                           x-text="metodo">
                                    </label>
                                </div>
                            </template>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between fs-4 fw-bold my-3">
                            <span>Total a Pagar:</span>
                            <span x-text="`₡${total.toLocaleString('es-CR')}`"></span>
                        </div>

                        <div class="d-grid">
                            <button @click="confirmarPedidoFinal" 
                                    class="btn btn-success btn-lg" 
                                    :disabled="isLoading">
                                <span x-show="isLoading" class="spinner-border spinner-border-sm"></span>
                                <span x-show="!isLoading">Confirmar Pedido</span>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layouts.cliente>