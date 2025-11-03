<x-layouts.cliente title="Mi Perfil">

    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <h1 class="display-5 fw-bold mb-4">Mi Perfil</h1>

            <div x-data="{
                token: null,
                user: {
                    usuario: '' // Objeto de usuario
                },
                telefono: '',   // Teléfono (editable)
                isLoading: false,
                error: '',
                success: '',

                init() {
                    // 1. Guardián de Autenticación
                    this.token = localStorage.getItem('token');
                    if (!this.token) {
                        window.location.href = '/login?redirect=/perfil';
                        return;
                    }

                    // 2. Cargar datos del localStorage
                    const userData = JSON.parse(localStorage.getItem('user'));
                    if (userData) {
                        this.user = userData;
                        // Asumimos que 'checkout_data' está cargado (lo pedimos en la API de Login)
                        if (userData.checkout_data) {
                            this.telefono = userData.checkout_data.telefono;
                        }
                    } else {
                        // Si no hay datos de usuario (raro, pero posible), cierra sesión
                        this.$root.logout();
                    }
                },

                async guardarCambios() {
                    this.isLoading = true;
                    this.error = '';
                    this.success = '';

                    try {
                        // 1. Llamar a la API de 'updateProfile' (Paso 2.12)
                        const response = await axios.put('/api/user/profile', 
                            { telefono: this.telefono },
                            {
                                headers: { 'Authorization': `Bearer ${this.token}` }
                            }
                        );
                        
                        // 2. Actualizar el localStorage con los nuevos datos
                        localStorage.setItem('user', JSON.stringify(response.data.user));
                        this.success = '¡Teléfono actualizado con éxito!';

                    } catch (err) {
                        if (err.response && err.response.status === 422) {
                            // Error de validación (ej. teléfono ya existe)
                            this.error = err.response.data.errors.telefono[0];
                        } else {
                            this.error = 'No se pudo guardar. Inténtalo de nuevo.';
                        }
                    } finally {
                        this.isLoading = false;
                    }
                }
            }">

                <ul class="nav nav-tabs mb-4" id="perfilTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab" aria-controls="info" aria-selected="true">Información Personal</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="lealtad-tab" data-bs-toggle="tab" data-bs-target="#lealtad" type="button" role="tab" aria-controls="lealtad" aria-selected="false">Mi Nivel de Lealtad</button>
                    </li>
                </ul>

                <div class="tab-content" id="perfilTabsContent">
                    
                    <div class="tab-pane fade show active" id="info" role="tabpanel" aria-labelledby="info-tab">
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4 p-md-5">
                                
                                <div x-show="success" class="alert alert-success" x-text="success"></div>
                                <div x-show="error" class="alert alert-danger" x-text="error"></div>

                                <form @submit.prevent="guardarCambios">
                                    <div class="mb-3">
                                        <label for="usuario" class="form-label">Usuario</label>
                                        <input type="text" 
                                               class="form-control form-control-lg" 
                                               id="usuario" 
                                               :value="user.usuario"
                                               disabled 
                                               readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label for="telefono" class="form-label">Teléfono (8 dígitos)</label>
                                        <input type="tel" 
                                               class="form-control form-control-lg" 
                                               id="telefono" 
                                               x-model="telefono"
                                               maxlength="8"
                                               pattern="[0-9]{8}"
                                               required>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" 
                                                class="btn btn-primary btn-lg" 
                                                :disabled="isLoading">
                                            <span x-show="isLoading" class="spinner-border spinner-border-sm"></span>
                                            <span x-show="!isLoading">Guardar Cambios</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="lealtad" role="tabpanel" aria-labelledby="lealtad-tab">
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4 p-md-5 text-center">
                                <h3 class="fw-bold">Nivel: Bronce 🥉</h3>
                                <p class="fs-4">0 Puntos</p>
                                <p class="text-muted">¡Estás a 100 puntos de alcanzar el Nivel Plata!</p>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                                </div>
                                <small class="mt-4">(La lógica de puntos se implementará en la Fase 5)</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body p-4 text-center">
                        <p class="text-muted">¿Deseas salir de tu cuenta?</p>
                        <button @click="$root.logout()" class="btn btn-danger">
                            Cerrar Sesión
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</x-layouts.cliente>