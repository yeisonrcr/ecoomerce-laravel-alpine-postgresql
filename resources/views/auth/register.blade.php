<x-layouts.cliente title="Crear Cuenta">

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    
                    <h1 class="display-5 fw-bold text-center mb-4">Crear Cuenta</h1>

                    <div x-data="{
                        usuario: '',
                        telefono: '',
                        password: '',
                        password_confirmation: '',
                        errors: {}, // Objeto para guardar múltiples errores
                        isLoading: false,

                        async intentarRegistro() {
                            this.isLoading = true;
                            this.errors = {}; // Limpia errores antiguos

                            // Validación simple en frontend (para la contraseña)
                            if (this.password !== this.password_confirmation) {
                                this.errors.password = ['Las contraseñas no coinciden.'];
                                this.isLoading = false;
                                return; // Detiene el envío
                            }

                            try {
                                // 1. Llamar a la API de Registro (de la Fase 1)
                                const response = await axios.post('/api/register', {
                                    usuario: this.usuario,
                                    telefono: this.telefono,
                                    password: this.password,
                                });

                                // 2. Guardar el token y el usuario
                                localStorage.setItem('token', response.data.token);
                                localStorage.setItem('user', JSON.stringify(response.data.user));

                                // 3. Redirigir al carrito
                                window.location.href = '/carrito';

                            } catch (err) {
                                // 4. Manejar errores de la API
                                if (err.response && err.response.status === 422) {
                                    // Error de validación (ej. usuario ya existe)
                                    this.errors = err.response.data.errors;
                                } else {
                                    // Otro error
                                    this.errors.general = ['No se pudo conectar. Inténtalo de nuevo.'];
                                }
                                console.error(err);
                            } finally {
                                this.isLoading = false;
                            }
                        }
                    }">

                        <div x-show="errors.general" 
                             class="alert alert-danger" 
                             x-text="errors.general">
                        </div>

                        <form @submit.prevent="intentarRegistro">
                            
                            <div class="mb-3">
                                <label for="usuario" class="form-label">Usuario (Email o Apodo)</label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       id="usuario" 
                                       x-model="usuario"
                                       required>
                                <div x-show="errors.usuario" 
                                     class="text-danger small mt-1" 
                                     x-text="errors.usuario ? errors.usuario[0] : ''">
                                </div>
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
                                <div x-show="errors.telefono" 
                                     class="text-danger small mt-1" 
                                     x-text="errors.telefono ? errors.telefono[0] : ''">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña (mínimo 8 caracteres)</label>
                                <input type="password" 
                                       class="form-control form-control-lg" 
                                       id="password" 
                                       x-model="password"
                                       minlength="8"
                                       required>
                                <div x-show="errors.password" 
                                     class="text-danger small mt-1" 
                                     x-text="errors.password ? errors.password[0] : ''">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                                <input type="password" 
                                       class="form-control form-control-lg" 
                                       id="password_confirmation" 
                                       x-model="password_confirmation"
                                       required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" 
                                        class="btn btn-primary btn-lg"
                                        :disabled="isLoading">
                                    
                                    <span x-show="isLoading" 
                                          class="spinner-border spinner-border-sm" 
                                          role="status" 
                                          aria-hidden="true"></span>
                                    
                                    <span x-show="!isLoading">
                                        Crear Cuenta
                                    </span>
                                </button>
                            </div>

                        </form>

                        <hr class="my-4">

                        <div class="text-center">
                            <p>¿Ya tienes cuenta?</p>
                            <a href="/login" class="btn btn-outline-secondary">
                                Inicia Sesión Aquí
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layouts.cliente>