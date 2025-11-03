<x-layouts.cliente title="Iniciar Sesión">

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    
                    <h1 class="display-5 fw-bold text-center mb-4">Iniciar Sesión</h1>

                    <div x-data="{
                        usuario: '',
                        password: '',
                        error: '',
                        isLoading: false,

                        async intentarLogin() {
                            this.isLoading = true;
                            this.error = '';

                            try {
                                // 1. Llamar a la API de Login (de la Fase 1)
                                const response = await axios.post('/api/login', {
                                    usuario: this.usuario,
                                    password: this.password,
                                });

                                // 2. Guardar el token y el usuario en localStorage
                                // (Usamos el mismo patrón que en tu carrito.blade.php)
                                localStorage.setItem('token', response.data.token);
                                localStorage.setItem('user', JSON.stringify(response.data.user));

                                // 3. Redirigir al carrito o al menú
                                window.location.href = '/carrito';

                            } catch (err) {
                                // 4. Manejar errores
                                if (err.response && err.response.status === 422) {
                                    // Error de validación (ej. credenciales incorrectas)
                                    this.error = err.response.data.errors.usuario[0];
                                } else {
                                    // Otro error (ej. la API no responde)
                                    this.error = 'No se pudo conectar. Inténtalo de nuevo.';
                                }
                                console.error(err);
                            } finally {
                                this.isLoading = false;
                            }
                        }
                    }">

                        <div x-show="error" 
                             class="alert alert-danger" 
                             x-text="error">
                        </div>

                        <form @submit.prevent="intentarLogin">
                            
                            <div class="mb-3">
                                <label for="usuario" class="form-label">Usuario (Email o Teléfono)</label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       id="usuario" 
                                       x-model="usuario"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" 
                                       class="form-control form-control-lg" 
                                       id="password" 
                                       x-model="password"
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
                                        Entrar
                                    </span>
                                </button>
                            </div>

                        </form>

                        <hr class="my-4">

                        <div class="text-center">
                            <p>¿No tienes cuenta?</p>
                            <a href="/register" class="btn btn-outline-secondary">
                                Regístrate Aquí
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layouts.cliente>