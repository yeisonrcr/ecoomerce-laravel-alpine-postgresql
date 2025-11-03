<x-layouts.cliente title="Menú Principal">

    <div x-data="{
        menuItems: [],
        categorias: [],
        filtroCategoria: 'todas',
        isLoading: true,
        productoSeleccionado: null,
        bsModal: null, // El objeto Modal de Bootstrap

        init() {
            this.cargarMenu();
            
            // Creamos la instancia del Modal de Bootstrap
            this.bsModal = new bootstrap.Modal(this.$refs.modal);
        },

        async cargarMenu() {
            this.isLoading = true;
            try {
                // Llama a la API pública /api/menu
                const response = await axios.get('/api/menu');
                this.menuItems = response.data;
                // Extrae categorías únicas y las añade al filtro
                const cats = this.menuItems.map(item => item.categoria);
                this.categorias = ['todas', ...new Set(cats.filter(c => c))];
            } catch (error) {
                console.error('Error cargando el menú:', error);
                alert('No se pudo cargar el menú. Revisa la consola y la API.');
            } finally {
                this.isLoading = false;
            }
        },

        abrirModal(item) {
            if (!item.disponible) return; // No abrir si no está disponible
            this.productoSeleccionado = { ...item, cantidad: 1 };
            this.bsModal.show(); // Muestra el modal
        },
        cerrarModal() {
            this.bsModal.hide(); // Oculta el modal
            this.productoSeleccionado = null; // Limpia el producto
        },

        agregarProductoAlCarrito() {
            if (!this.productoSeleccionado) return;
            // Dispara el evento global para que el layout lo escuche
            this.$dispatch('agregar-item', { ...this.productoSeleccionado });
            this.cerrarModal();
        }
    }">
    
        <div class="mb-4">
            <template x-for="categoria in categorias" :key="categoria">
                <button @click="filtroCategoria = categoria"
                        :class="filtroCategoria === categoria ? 'btn-primary' : 'btn-outline-primary'"
                        class="btn rounded-pill me-2 mb-2 text-capitalize">
                    <span x-text="categoria"></span>
                </button>
            </template>
        </div>
        <div x-show="!isLoading" class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            
            <template x-for="item in menuItems.filter(i => filtroCategoria === 'todas' || i.categoria === filtroCategoria)" :key="item.id">
                
                <div class="col">
                    <div @click="abrirModal(item)" 
                         :class="{ 
                             'cursor-pointer': item.disponible, 
                             'opacity-50 pe-none': !item.disponible 
                         }"
                         class="card h-100 shadow-sm">
                        
                        <img :src="item.imagen_url" alt="Imagen del producto" class="card-img-top" style="height: 200px; object-fit: cover;">

                        <div class="card-body">
                            <h5 class="card-title fw-semibold" x-text="item.nombre"></h5>
                            <p class="card-text text-muted small" x-text="item.descripcion"></p>
                            <p class="card-text fs-5 fw-bold" x-text="`₡${parseFloat(item.precio).toLocaleString('es-CR')}`"></p>
                            
                            <span x-show="!item.disponible" class="badge bg-danger-subtle text-danger-emphasis rounded-pill">
                                No disponible
                            </span>
                        </div>
                    </div>
                </div>
            </template>
        </div>


        <div class="modal fade" x-ref="modal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" x-show="productoSeleccionado">
                    <template x-if="productoSeleccionado">
                        <div>
                            <div class="modal-header border-0">
                                <h5 class="modal-title fs-3 fw-bold" x-text="productoSeleccionado.nombre"></h5>
                                <button type="button" class="btn-close" @click="cerrarModal" aria-label="Close"></button>
                            </div>
                            
                            <img :src="productoSeleccionado.imagen_url" 
                                 alt="Imagen del producto" 
                                 class="img-fluid" style="width: 100%; height: 250px; object-fit: cover;">
                            
                            <div class="modal-body p-4">
                                <p class="text-muted" x-text="productoSeleccionado.descripcion"></p>
                                
                                <p class="fs-3 fw-bold text-dark my-3" 
                                   x-text="`₡${(parseFloat(productoSeleccionado.precio) * productoSeleccionado.cantidad).toLocaleString('es-CR')}`">
                                </p>

                                <div class="d-flex align-items-center justify-content-center gap-3 mb-4">
                                    <button @click="productoSeleccionado.cantidad = Math.max(1, productoSeleccionado.cantidad - 1)"
                                            class="btn btn-light btn-lg rounded-circle" style="width: 50px; height: 50px;">
                                        -
                                    </button>
                                    <span class="fs-3 fw-bold" style="min-width: 50px; text-align: center;" x-text="productoSeleccionado.cantidad"></span>
                                    <button @click="productoSeleccionado.cantidad++"
                                            class="btn btn-light btn-lg rounded-circle" style="width: 50px; height: 50px;">
                                        +
                                    </button>
                                </div>
                            </div>

                            <div class="modal-footer p-3 border-0">
                                <button @click="agregarProductoAlCarrito()"
                                        class="btn btn-primary btn-lg w-100">
                                    Agregar al Carrito
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</x-layouts.cliente>