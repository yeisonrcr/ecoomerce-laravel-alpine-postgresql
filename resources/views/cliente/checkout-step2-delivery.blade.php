<x-layouts.cliente title="Checkout - Datos de Entrega">

    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div x-data="{
                telefono: '',
                descripcion_ubicacion: '',
                ubicacion_lat: 9.9347,
                ubicacion_long: -84.0875,
                mapa: null,
                marcador: null,
                error: '',
                isLoading: false,
                
                init() {
                    const user = JSON.parse(localStorage.getItem('user'));
                    if (user && user.checkout_data) {
                        this.telefono = user.checkout_data.telefono;
                    }
                    this.$nextTick(() => {
                        this.inicializarMapa();
                    });
                },

                inicializarMapa() {
                    try {
                        this.mapa = L.map(this.$refs.mapa).setView([this.ubicacion_lat, this.ubicacion_long], 14);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href=\'https://www.openstreetmap.org/copyright\'>OpenStreetMap</a> contributors'
                        }).addTo(this.mapa);
                        this.marcador = L.marker([this.ubicacion_lat, this.ubicacion_long], {
                            draggable: true
                        }).addTo(this.mapa);
                        this.marcador.on('dragend', (e) => {
                            const latlng = e.target.getLatLng();
                            this.ubicacion_lat = latlng.lat;
                            this.ubicacion_long = latlng.lng;
                        });
                    } catch(e) {
                        this.error = 'No se pudo cargar el mapa. Revisa tu conexión.';
                        console.error('Error inicializando Leaflet:', e);
                    }
                },

                usarMiUbicacion() {
                    if (!navigator.geolocation) {
                        this.error = 'Tu navegador no soporta GPS.';
                        return;
                    }
                    navigator.geolocation.getCurrentPosition((posicion) => {
                        this.ubicacion_lat = posicion.coords.latitude;
                        this.ubicacion_long = posicion.coords.longitude;
                        const nuevaPos = [this.ubicacion_lat, this.ubicacion_long];
                        this.mapa.setView(nuevaPos, 16);
                        this.marcador.setLatLng(nuevaPos);
                    }, () => {
                        this.error = 'No se pudo obtener tu ubicación. Activa los permisos.';
                    });
                },

                validarZona() {
                    const DENTRO_DE_ZONA = true; 
                    if (!DENTRO_DE_ZONA) {
                        this.error = 'La ubicación seleccionada está fuera de nuestra zona de entrega.';
                        return false;
                    }
                    return true;
                },

                confirmarPedidoDelivery() {
                    this.isLoading = true;
                    this.error = '';

                    if (this.telefono.length !== 8) {
                        this.error = 'Por favor, ingresa un número de 8 dígitos.';
                        this.isLoading = false;
                        return;
                    }
                    if (!this.validarZona()) {
                        this.isLoading = false;
                        return;
                    }

                    // ***** LA CORRECCIÓN ESTÁ AQUÍ *****
                    const checkoutData = {
                        tipo: 'delivery',
                        telefono_cliente: this.telefono, // <-- Cambiado de 'telefono'
                        ubicacion_lat: this.ubicacion_lat,
                        ubicacion_long: this.ubicacion_long,
                        descripcion_ubicacion: this.descripcion_ubicacion
                    };
                    // ***** FIN DE LA CORRECCIÓN *****
                    
                    localStorage.setItem('checkoutData', JSON.stringify(checkoutData));
                    window.location.href = '/checkout/step3';
                }
            }">
                
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h2 fw-bold mb-2">🚗 Datos de Entrega</h1>
                        <p class="text-muted mb-4">Indícanos dónde te entregamos el pedido.</p>
                        
                        <div x-show="error" 
                             class="alert alert-danger" 
                             x-text="error">
                        </div>

                        <form @submit.prevent="confirmarPedidoDelivery">
                            
                            <div class="mb-3">
                                <label class="form-label">Tu Ubicación (mueve el pin)</label>
                                <div x-ref="mapa" style="height: 300px; border-radius: 8px;"></div>
                                <button type="button" @click="usarMiUbicacion()" class="btn btn-outline-primary btn-sm mt-2">
                                    Usar mi ubicación GPS
                                </button>
                            </div>
                            
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Tu número de teléfono (8 dígitos)</label>
                                <input type="tel" 
                                       class="form-control form-control-lg" 
                                       id="telefono" 
                                       x-model="telefono"
                                       maxlength="8"
                                       pattern="[0-9]{8}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="descripcion_ubicacion" class="form-label">Descripción Adicional (Opcional)</label>
                                <textarea class="form-control" 
                                          id="descripcion_ubicacion" 
                                          rows="3" 
                                          x-model="descripcion_ubicacion"
                                          placeholder="Ej: Casa esquinera, portón negro, segunda planta"></textarea>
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