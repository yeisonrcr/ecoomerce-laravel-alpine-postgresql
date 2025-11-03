<x-layouts.cliente title="Checkout - Confirmar Retiro">

    <div class="row justify-content-center">
        <div class="col-lg-6">
            
            <div x-data="{
                telefono: '',
                error: '',
                isLoading: false,

                init() {
                    const user = JSON.parse(localStorage.getItem('user'));
                    if (user && user.checkout_data) {
                        this.telefono = user.checkout_data.telefono;
                    }
                },

                confirmarPedidoPickup() {
                    this.isLoading = true;
                    this.error = '';

                    if (this.telefono.length !== 8) {
                        this.error = 'Por favor, ingresa un número de 8 dígitos.';
                        this.isLoading = false;
                        return;
                    }

                    // ***** LA CORRECCIÓN ESTÁ AQUÍ *****
                    const checkoutData = {
                        tipo: 'pickup',
                        telefono_cliente: this.telefono, // <-- Cambiado de 'telefono'
                        ubicacion_lat: null,
                        ubicacion_long: null,
                        descripcion_ubicacion: 'Retiro en tienda'
                    };
                    // ***** FIN DE LA CORRECCIÓN *****
                    
                    localStorage.setItem('checkoutData', JSON.stringify(checkoutData));
                    window.location.href = '/checkout/step3';
                }
            }">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h2 fw-bold mb-2">🛍️ Confirmar Retiro</h1>
                        <p class="text-muted mb-4">Revisaremos tu pedido y te avisaremos cuando esté listo.</p>

                        <div x-show="error" 
                             class="alert alert-danger" 
                             x-text="error">
                        </div>

                        <form @submit.prevent="confirmarPedidoPickup">
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Tu número de teléfono (8 dígitos)</label>
                                <input type="tel" 
                                       class="form-control form-control-lg" 
                                       id="telefono" 
                                       x-model="telefono"
                                       maxlength="8"
                                       pattern="[0-9]{8}"
                                       required>
                                <div class="form-text">
                                    Usaremos este número para contactarte si hay un problema.
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" 
                                        class="btn btn-primary btn-lg"
                                        :disabled="isLoading">
                                    <span x-show="isLoading" class="spinner-border spinner-border-sm"></span>
                                    <span x-show="!isLoading">Confirmar y continuar</span>
                                </button>
                                <a href="/checkout/step1" class="btn btn-outline-secondary">← Volver</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-layouts.cliente>