<script setup>
// Importar 'reactive' para formularios y 'ref' para estado
import { reactive, ref } from 'vue';
// Importar el router de Inertia para enviar el formulario
import { router } from '@inertiajs/vue3';

// Usar 'reactive' para el formulario (recomendado por Inertia)
const form = reactive({
  usuario: '',
  password: '',
});

// 'ref' para manejar errores de login y estado de carga
const error = ref('');
const isLoading = ref(false);

// Función que se llama al enviar el formulario
const handleLogin = () => {
  isLoading.value = true;
  error.value = ''; // Limpiar errores anteriores

  // Usar Inertia.post para enviar el formulario
  // Esto usa Sesiones, no Tokens
  router.post('/admin/login', form, {
    preserveState: true, // Mantiene el estado de Vue si hay error
    onStart: () => { isLoading.value = true; },
    onFinish: () => { isLoading.value = false; },
    onSuccess: () => {
      // No hacemos nada aquí. El backend nos redirigirá
      // a /admin/dashboard y Inertia cargará esa página.
    },
    onError: (errors) => {
      // Si el backend devuelve un error de validación
      if (errors.usuario) {
        error.value = errors.usuario;
      } else {
        error.value = 'Ocurrió un error inesperado.';
      }
    }
  });
};
</script>

<template>
  <div class="login-page">
    <div class="login-container">
      
      <div class="login-header">
        <h1>Panel de Administración</h1>
        <p>Ingresa tus credenciales</p>
      </div>

      <form @submit.prevent="handleLogin" class="login-form">
        
        <div v-if="error" class="error-message">
          {{ error }}
        </div>

        <div class="form-group">
          <label for="usuario">Usuario</label>
          <input
            id="usuario"
            type="text"
            v-model="form.usuario"
            placeholder="admin@email.com"
            autocomplete="username"
          />
        </div>

        <div class="form-group">
          <label for="password">Contraseña</label>
          <input
            id="password"
            type="password"
            v-model="form.password"
            placeholder="••••••••"
            autocomplete="current-password"
          />
        </div>

        <button type="submit" class="submit-btn" :disabled="isLoading">
          <span v-if="!isLoading">Iniciar Sesión</span>
          <span v-else class="spinner-small"></span>
        </button>
      </form>
    </div>
  </div>
</template>

<style scoped>
/* Estilos de la página de Login (Dark) */
.login-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #0f1419 0%, #1a1f2e 100%);
  padding: 1rem;
}
.login-container {
  width: 100%;
  max-width: 420px;
  background: #1a1f2e;
  border: 1px solid #2d3748;
  border-radius: 1rem;
  padding: 2.5rem;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
}

/* Header */
.login-header {
  text-align: center;
  margin-bottom: 2rem;
}
.login-header h1 {
  color: #fff;
  font-size: 1.75rem;
  font-weight: 700;
  margin: 0 0 0.5rem 0;
}
.login-header p {
  color: #94a3b8;
  margin: 0;
}

/* Formulario */
.login-form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}
.error-message {
  background: #7f1d1d;
  border: 1px solid #991b1b;
  color: #fca5a5;
  padding: 0.75rem;
  border-radius: 0.5rem;
  text-align: center;
  font-size: 0.875rem;
}
.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}
.form-group label {
  color: #e2e8f0;
  font-size: 0.875rem;
  font-weight: 500;
}
.form-group input {
  background: #0f1419;
  border: 1px solid #2d3748;
  color: #fff;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem;
  font-size: 1rem;
  transition: border-color 0.2s;
}
.form-group input:focus {
  outline: none;
  border-color: #3b82f6;
}
.form-group input::placeholder {
  color: #475569;
}

/* Botón */
.submit-btn {
  background: #3b82f6;
  color: #fff;
  border: none;
  padding: 0.875rem;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s;
  margin-top: 0.5rem;
  height: 46px;
}
.submit-btn:hover:not(:disabled) {
  background: #2563eb;
}
.submit-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* Spinner pequeño para botón */
.spinner-small {
  display: inline-block;
  width: 16px;
  height: 16px;
  border: 2px solid #fff;
  border-top-color: transparent;
  border-radius: 50%;
  animation: spin 0.6s linear infinite;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}
</style>