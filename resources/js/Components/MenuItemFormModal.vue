<script setup>
import { computed, ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useMenuStore } from '@/stores/menuStore.js';
import Modal from '@/Components/Modal.vue';

const menuStore = useMenuStore();

const isModalOpen = computed(() => menuStore.isModalOpen);
const editingItem = computed(() => menuStore.editingItem);
const isUpdating = computed(() => !!menuStore.editingItem);

const imagePreview = ref(null);

const form = useForm({
  _method: 'POST',
  nombre: '',
  descripcion: '',
  precio: 0.00,
  categoria: '',
  disponible: true,
  imagen: null,
});

watch(editingItem, (newItem) => {
  if (newItem) {
    form._method = 'POST';
    form.nombre = newItem.nombre;
    form.descripcion = newItem.descripcion;
    form.precio = newItem.precio;
    form.categoria = newItem.categoria;
    form.disponible = newItem.disponible;
    form.imagen = null;
    imagePreview.value = newItem.imagen_url;
  } else {
    form.reset();
    form._method = 'POST';
    imagePreview.value = null;
  }
  form.clearErrors();
});

const onFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    form.imagen = file;
    imagePreview.value = URL.createObjectURL(file);
  }
};

const closeModal = () => {
  menuStore.closeModal();
};

const submit = () => {
  const url = isUpdating.value
    ? '/api/admin/menu/' + editingItem.value.id
    : '/api/admin/menu';

  form.post(url, {
    preserveScroll: true,
    onSuccess: () => {
      menuStore.closeModal();
      menuStore.fetchItems();
    },
    onError: (errors) => {
      console.error('Errores de validación:', errors);
    },
  });
};
</script>

<template>
  <Modal :show="isModalOpen" max-width="2xl" @close="closeModal">
    <div class="modal-padding">
      
      <div class="modal-header">
        <h2 class="modal-title">{{ isUpdating ? 'Editar' : 'Crear' }} Item del Menú</h2>
        <button @click="closeModal" class="modal-close-btn">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <form @submit.prevent="submit" class="modal-body">
        
        <div class="form-grid">
          
          <div class="form-col-left">
            <div class="form-group">
              <label for="nombre">Nombre</label>
              <input id="nombre" type="text" v-model="form.nombre" required />
              <div v-if="form.errors.nombre" class="form-error">{{ form.errors.nombre }}</div>
            </div>

            <div class="form-group">
              <label for="descripcion">Descripción</label>
              <textarea id="descripcion" v-model="form.descripcion" rows="3"></textarea>
              <div v-if="form.errors.descripcion" class="form-error">{{ form.errors.descripcion }}</div>
            </div>

            <div class="form-row-2">
              <div class="form-group">
                <label for="precio">Precio (₡)</label>
                <input id="precio" type="number" step="0.01" v-model="form.precio" required />
                <div v-if="form.errors.precio" class="form-error">{{ form.errors.precio }}</div>
              </div>

              <div class="form-group">
                <label for="categoria">Categoría</label>
                <input id="categoria" type="text" v-model="form.categoria" required />
                <div v-if="form.errors.categoria" class="form-error">{{ form.errors.categoria }}</div>
              </div>
            </div>

            <div class="form-group form-check-group">
              <input id="disponible" type="checkbox" v-model="form.disponible" :checked="form.disponible" />
              <label for="disponible">Disponible para la venta</label>
              <div v-if="form.errors.disponible" class="form-error">{{ form.errors.disponible }}</div>
            </div>
          </div>

          <div class="form-col-right">
            <label>Imagen</label>
            <div class="image-upload-box">
              <img v-if="imagePreview" :src="imagePreview" alt="Vista previa" class="image-preview" />
              <div v-else class="image-placeholder">
                <i class="fas fa-image"></i>
                <span>Sin Imagen</span>
              </div>
              <input type="file" @change="onFileChange" accept="image/*" class="image-input" />
            </div>
            <div v-if="form.errors.imagen" class="form-error">{{ form.errors.imagen }}</div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" @click="closeModal" class="btn btn-secondary">
            Cancelar
          </button>
          <button type="submit" class="btn btn-primary" :disabled="form.processing">
            <span v-if="form.processing">Guardando...</span>
            <span v-else>{{ isUpdating ? 'Actualizar' : 'Crear' }}</span>
          </button>
        </div>

      </form>
    </div>
  </Modal>
</template>

<style scoped>
.modal-padding { padding: 1.5rem; }
.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #2d3748;
  padding-bottom: 1rem;
}
.modal-title { font-size: 1.5rem; font-weight: 600; color: #fff; }
.modal-close-btn {
  background: none; border: none; color: #94a3b8; font-size: 1.25rem;
  cursor: pointer; padding: 0.5rem; line-height: 1; transition: color 0.2s;
}
.modal-close-btn:hover { color: #fff; }

.modal-body { padding-top: 1.5rem; }
.form-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1.5rem;
}
@media (min-width: 768px) {
  .form-grid { grid-template-columns: 2fr 1fr; }
}

.form-group { margin-bottom: 1rem; }
.form-group label {
  display: block; font-size: 0.875rem; font-weight: 500;
  color: #94a3b8; margin-bottom: 0.25rem;
}
.form-group input[type="text"],
.form-group input[type="number"],
.form-group textarea {
  width: 100%;
  background: #0f1419;
  border: 1px solid #2d3748;
  color: #fff;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem;
}
.form-group input:focus, .form-group textarea:focus {
  outline: none; border-color: #3b82f6;
}
.form-row-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}
.form-check-group {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
.form-check-group label { margin-bottom: 0; }
.form-check-group input { width: 1rem; height: 1rem; }

.image-upload-box {
  width: 100%;
  position: relative;
  border: 2px dashed #2d3748;
  border-radius: 0.5rem;
  overflow: hidden;
  padding-top: 60%;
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
.form-error {
  color: #fca5a5;
  font-size: 0.875rem;
  margin-top: 0.25rem;
}

.modal-footer {
  margin-top: 2rem;
  padding-top: 1.5rem;
  border-top: 1px solid #2d3748;
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
}
.btn {
  display: inline-flex; align-items: center; gap: 0.5rem;
  border: none; padding: 0.65rem 1.25rem; border-radius: 0.375rem;
  cursor: pointer; font-size: 0.875rem; font-weight: 600;
  transition: background-color 0.2s;
}
.btn-primary { background: #3b82f6; color: #fff; }
.btn-primary:hover { background: #2563eb; }
.btn-primary:disabled { background: #1e40af; cursor: not-allowed; }
.btn-secondary { background: #4a5568; color: #e2e8f0; }
.btn-secondary:hover { background: #6b7280; }
</style>