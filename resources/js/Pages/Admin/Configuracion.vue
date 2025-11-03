<script setup>
import { onMounted, ref, computed, watch, nextTick } from 'vue';
import { useConfigStore } from '@/stores/configStore.js';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useForm } from '@inertiajs/vue3';

defineOptions({ layout: AdminLayout });

const configStore = useConfigStore();

const logoPreview = ref(null);
const isLoading = computed(() => configStore.isLoading);
const error = computed(() => configStore.error);
const successMessage = ref('');

const form = useForm({
  _method: 'POST',
  nombre: '',
  logo: null,
  permite_delivery: false,
  permite_pickup: false,
  permite_mesa_qr: false,
  horario_apertura: '09:00',
  horario_cierre: '21:00',
});

const activeTab = ref('general');

watch(() => configStore.configData, (newData) => {
  if (newData) {
    form.defaults(newData);
    form.reset();
    logoPreview.value = newData.logo_url;
  }
});

onMounted(() => {
  if (!configStore.configData) {
    configStore.fetchConfig();
  } else {
    form.defaults(configStore.configData);
    form.reset();
    logoPreview.value = configStore.configData.logo_url;
  }
});

const selectTab = (tab) => {
  activeTab.value = tab;
};

const onLogoChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    form.logo = file;
    logoPreview.value = URL.createObjectURL(file);
  }
};

const submit = () => {
  successMessage.value = '';
  form.post('/api/admin/configuracion', {
    preserveScroll: true,
    onSuccess: () => {
      successMessage.value = '¡Configuración guardada exitosamente!';
      configStore.fetchConfig();
    },
    onError: (errors) => {
      console.error('Error al guardar configuración:', errors);
      successMessage.value = '';
    },
    onFinish: () => {
      setTimeout(() => { successMessage.value = ''; }, 3000);
    }
  });
};
</script>

<template>
  <div>
    <div class="page-header">
      <h1>Configuración del Negocio</h1>
      <p>Ajusta los detalles de tu negocio, zonas de entrega y horarios.</p>
    </div>

    <div v-if="isLoading" class="loading-box">
      <div class="spinner"></div>
      <p>Cargando configuración...</p>
    </div>
    <div v-if="error" class="error-box">
      {{ error }}
      <button @click="configStore.fetchConfig()" class="btn-retry">Reintentar</button>
    </div>
    
    <div v-if="successMessage" class="success-box">
      {{ successMessage }}
    </div>

    <div v-if="!isLoading && !error" class="config-container">
      
      <div class="tab-nav">
        <button 
          @click="selectTab('general')" 
          :class="{ 'active': activeTab === 'general' }"
        >
          <i class="fas fa-cog"></i> General
        </button>
        <button 
          @click="selectTab('horarios')" 
          :class="{ 'active': activeTab === 'horarios' }"
        >
          <i class="fas fa-clock"></i> Horarios
        </button>
      </div>

      <form @submit.prevent="submit" class="form-content">
        
        <div v-show="activeTab === 'general'" class="tab-content">
          <div class="form-grid-general">
            
            <div class="form-col">
              <div class="form-group">
                <label for="nombre">Nombre del Negocio</label>
                <input id="nombre" type="text" v-model="form.nombre" required />
                <div v-if="form.errors.nombre" class="form-error">{{ form.errors.nombre }}</div>
              </div>

              <h3 class="col-title">Módulos Activos</h3>
              <div class="form-check-group">
                <input id="permite_delivery" type="checkbox" v-model="form.permite_delivery" :checked="form.permite_delivery" />
                <label for="permite_delivery">Permitir Delivery</label>
              </div>
              <div class="form-check-group">
                <input id="permite_pickup" type="checkbox" v-model="form.permite_pickup" :checked="form.permite_pickup" />
                <label for="permite_pickup">Permitir Retiro en Tienda (Pickup)</label>
              </div>
              <div class="form-check-group">
                <input id="permite_mesa_qr" type="checkbox" v-model="form.permite_mesa_qr" :checked="form.permite_mesa_qr" />
                <label for="permite_mesa_qr">Permitir Pedidos en Mesa (QR)</label>
              </div>
            </div>

            <div class="form-col">
              <label>Logo del Negocio</label>
              <div class="image-upload-box">
                <img v-if="logoPreview" :src="logoPreview" alt="Vista previa" class="image-preview" />
                <div v-else class="image-placeholder">
                  <i class="fas fa-image"></i>
                  <span>Sin Logo</span>
                </div>
                <input type="file" @change="onLogoChange" accept="image/*" class="image-input" />
              </div>
              <div v-if="form.errors.logo" class="form-error">{{ form.errors.logo }}</div>
            </div>

          </div>
        </div>

        <div v-show="activeTab === 'horarios'" class="tab-content">
          <h3 class="col-title">Horario de Operación</h3>
          <p class="tab-description">
            Define la hora en que tu negocio abre y cierra.
          </p>
          <div class="form-row-2">
            <div class="form-group">
              <label for="horario_apertura">Hora de Apertura</label>
              <input id="horario_apertura" type="time" v-model="form.horario_apertura" required />
              <div v-if="form.errors.horario_apertura" class="form-error">{{ form.errors.horario_apertura }}</div>
            </div>
            <div class="form-group">
              <label for="horario_cierre">Hora de Cierre</label>
              <input id="horario_cierre" type="time" v-model="form.horario_cierre" required />
              <div v-if="form.errors.horario_cierre" class="form-error">{{ form.errors.horario_cierre }}</div>
            </div>
          </div>
        </div>

        <div class="form-footer">
          <button type="submit" class="btn btn-primary" :disabled="form.processing">
            <span v-if="form.processing">Guardando...</span>
            <span v-else>Guardar Cambios</span>
          </button>
        </div>
      </form>
    </div>

  </div>
</template>

<style scoped>
.page-header { margin-bottom: 2rem; }
.page-header h1 { font-size: 2rem; font-weight: 700; color: #fff; margin: 0; }
.page-header p { font-size: 1.125rem; color: #94a3b8; margin: 0; }

.loading-box, .error-box, .success-box {
  display: flex; flex-direction: column; align-items: center; justify-content: center;
  padding: 4rem; background: #1a1f2e; border-radius: 0.75rem; color: #e2e8f0;
  margin-bottom: 1.5rem;
}
.error-box { background: #441c1c; color: #f8baba; border: 1px solid #dc2626; }
.success-box { background: #164e3b; color: #a7f3d0; border: 1px solid #34d399; }
.btn-retry {
  background: #3b82f6; color: #fff; border: none; padding: 0.5rem 1rem;
  border-radius: 0.375rem; cursor: pointer; margin-top: 1rem; transition: background 0.2s;
}
.btn-retry:hover { background: #2563eb; }
.spinner {
  width: 40px; height: 40px; border: 4px solid #2d3748;
  border-top-color: #3b82f6; border-radius: 50%;
  animation: spin 1s linear infinite; margin-bottom: 1rem;
}
@keyframes spin { to { transform: rotate(360deg); } }

.config-container {
  display: flex;
  background: #1a1f2e;
  border: 1px solid #2d3748;
  border-radius: 0.75rem;
  overflow: hidden;
  flex-direction: column;
}

@media (min-width: 768px) {
  .config-container {
    flex-direction: row;
  }
}

.tab-nav {
  display: flex;
  flex-direction: row;
  border-bottom: 1px solid #2d3748;
  padding: 0.5rem;
  background: #161a25;
  overflow-x: auto;
}
@media (min-width: 768px) {
  .tab-nav {
    flex-direction: column;
    width: 200px;
    flex-shrink: 0;
    border-bottom: none;
    border-right: 1px solid #2d3748;
    padding: 1.5rem 0.5rem;
  }
}
.tab-nav button {
  background: none; border: none; color: #94a3b8; padding: 0.75rem 1rem;
  border-radius: 0.375rem; cursor: pointer; text-align: left; font-weight: 500;
  display: flex; align-items: center; gap: 0.75rem; transition: all 0.2s; flex-shrink: 0;
}
.tab-nav button:hover {
  background: #2d3748;
  color: #fff;
}
.tab-nav button.active {
  background: #3b82f6;
  color: #fff;
}
.tab-nav button i {
  width: 20px;
  text-align: center;
}

.form-content {
  flex-grow: 1;
}
.tab-content {
  padding: 2rem;
}
.tab-description {
  color: #94a3b8;
  font-size: 0.875rem;
  margin-bottom: 1.5rem;
  max-width: 60ch;
}

.form-grid-general {
  display: grid;
  grid-template-columns: 1fr;
  gap: 2rem;
}
@media (min-width: 1024px) {
  .form-grid-general {
    grid-template-columns: 2fr 1fr;
  }
}

.col-title {
  font-size: 1.125rem;
  font-weight: 600;
  color: #e2e8f0;
  margin-top: 1rem;
  margin-bottom: 1rem;
  border-top: 1px solid #2d3748;
  padding-top: 1rem;
}
.form-group { margin-bottom: 1rem; }
.form-group label {
  display: block; font-size: 0.875rem; font-weight: 500;
  color: #94a3b8; margin-bottom: 0.25rem;
}
.form-group input[type="text"],
.form-group input[type="number"],
.form-group input[type="time"] {
  width: 100%;
  background: #0f1419;
  border: 1px solid #2d3748;
  color: #fff;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem;
}
.form-group input:focus {
  outline: none; border-color: #3b82f6;
}
.form-check-group {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  background: #2d3748;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem;
  margin-bottom: 0.5rem;
}
.form-check-group label { margin-bottom: 0; color: #e2e8f0; }
.form-check-group input { width: 1.25rem; height: 1.25rem; }
.form-error {
  color: #fca5a5;
  font-size: 0.875rem;
  margin-top: 0.25rem;
}
.form-row-2 {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1rem;
}
@media (min-width: 640px) {
  .form-row-2 {
    grid-template-columns: 1fr 1fr;
  }
}

.image-upload-box {
  width: 100%;
  max-width: 250px;
  position: relative;
  border: 2px dashed #2d3748;
  border-radius: 0.5rem;
  overflow: hidden;
  padding-top: 100%;
}
.image-preview, .image-placeholder {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}
.image-preview { object-fit: cover; }
.image-placeholder { color: #4b5563; }
.image-placeholder i { font-size: 2rem; }
.image-input {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  opacity: 0;
  cursor: pointer;
}

.form-footer {
  padding: 1.5rem;
  background: #161a25;
  border-top: 1px solid #2d3748;
  text-align: right;
}
.btn {
  display: inline-flex; align-items: center; gap: 0.5rem; border: none;
  padding: 0.65rem 1.25rem; border-radius: 0.375rem; cursor: pointer;
  font-size: 0.875rem; font-weight: 600; transition: background-color 0.2s;
}
.btn-primary { background: #3b82f6; color: #fff; }
.btn-primary:hover:not(:disabled) { background: #2563eb; }
.btn-primary:disabled { background: #1e40af; color: #94a3b8; cursor: not-allowed; }
.btn-secondary { background: #4a5568; color: #e2e8f0; }
.btn-secondary:hover { background: #6b7280; }
</style>