<x-layouts.cliente title="Carrito de Compras">
    <div class="container mt-4">
        <h1 class="display-5 fw-bold mb-4">Tu Carrito</h1>

        <div x-data="{
            items: [],
            totalGlobal: 0,
            
            init() {
                // Cargar directamente desde localStorage
                this.cargarCarrito();
                
                // Escuchar cambios en el carrito desde otros componentes
                window.addEventListener('agregar-item', () => {
                    this.cargarCarrito();
                });
                
                // Actualizar cada segundo para detectar cambios
                setInterval(() => {
                    this.cargarCarrito();
                }, 1000);
            },

            cargarCarrito() {
                const carritoGuardado = localStorage.getItem('carrito') || '[]';
                this.items = JSON.parse(carritoGuardado);
                this.calcularTotal();
            },

            calcularTotal() {
                this.totalGlobal = this.items.reduce((acumulado, item) => {
                    return acumulado + (item.precio * item.cantidad);
                }, 0);
            },

            actualizarCantidad(itemId, cantidad) {
                let item = this.items.find(i => i.id === itemId);
                if (!item) return;
                
                item.cantidad = Math.max(1, cantidad);
                
                // Guardar en localStorage
                localStorage.setItem('carrito', JSON.stringify(this.items));
                this.calcularTotal();
            },

            quitarItem(itemId) {
                this.items = this.items.filter(i => i.id !== itemId);
                
                // Guardar en localStorage
                localStorage.setItem('carrito', JSON.stringify(this.items));
                this.calcularTotal();
            },

            vaciarCarrito() {
                this.items = [];
                localStorage.setItem('carrito', JSON.stringify(this.items));
                this.calcularTotal();
            }
        }">

            <!-- Carrito vacío -->
            <div x-show="items.length === 0" class="text-center card shadow-sm border-0 p-5">
                <div class="card-body">
                    <h2 class="card-title h4">Tu carrito está vacío</h2>
                    <p class="card-text text-muted">Parece que aún no has agregado productos.</p>
                    <a href="/" class="btn btn-primary mt-3">
                        Ver Menú
                    </a>
                </div>
            </div>

            <!-- Carrito con items -->
            <div x-show="items.length > 0" class="row g-5">
                
                <!-- Lista de productos -->
                <div class="col-lg-8">
                    <div class="d-flex flex-column gap-3">
                        <template x-for="item in items" :key="item.id">
                            <div class="card shadow-sm border-0">
                                <div class="card-body">
                                    <div class="d-flex align-items-center gap-3">
                                        <img :src="item.imagen === 'default.png' ? 'https://via.placeholder.com/100x100.png?text=Item' : item.imagen" 
                                             alt="" 
                                             class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                        
                                        <div class="flex-grow-1">
                                            <h5 class="fw-semibold mb-0" x-text="item.nombre"></h5>
                                            <p class="text-muted mb-1" x-text="`₡${parseFloat(item.precio).toLocaleString('es-CR')}`"></p>
                                        </div>
                                        
                                        <div class="d-flex align-items-center border rounded p-1">
                                            <button @click="actualizarCantidad(item.id, item.cantidad - 1)" class="btn btn-sm btn-light p-0" style="width: 30px; height: 30px;">-</button>
                                            <span class="fw-bold px-3" x-text="item.cantidad"></span>
                                            <button @click="actualizarCantidad(item.id, item.cantidad + 1)" class="btn btn-sm btn-light p-0" style="width: 30px; height: 30px;">+</button>
                                        </div>
                                        
                                        <p class="fw-bold mb-0" style="min-width: 90px; text-align: right;" x-text="`₡${(item.precio * item.cantidad).toLocaleString('es-CR')}`"></p>
                                        
                                        <button @click="quitarItem(item.id)" class="btn-close" aria-label="Quitar"></button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Resumen -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 sticky-top" style="top: 100px;">
                        <div class="card-body p-4">
                            <h4 class="card-title fw-bold mb-3">Resumen</h4>
                            
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <span>Subtotal:</span>
                                    <span x-text="`₡${totalGlobal.toLocaleString('es-CR')}`"></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <span>Descuento:</span>
                                    <span>-₡0</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between px-0 fs-5 fw-bold">
                                    <span>Total:</span>
                                    <span x-text="`₡${totalGlobal.toLocaleString('es-CR')}`"></span>
                                </li>
                            </ul>

                            <a href="/checkout/step1" class="btn btn-success btn-lg w-100 mt-4">
                                Ir a Pagar
                            </a>
                            
                            <button @click="vaciarCarrito()" class="btn btn-link text-danger w-100 mt-2">
                                Vaciar Carrito
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.cliente>