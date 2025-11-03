<script setup>
import { computed } from 'vue';
import { useKanbanStore } from '@/stores/kanbanStore.js';
import Modal from '@/Components/Modal.vue';

const kanbanStore = useKanbanStore();
const isModalOpen = computed(() => kanbanStore.isModifModalOpen);
const pedido = computed(() => kanbanStore.selectedPedido);

const closeModal = () => {
  kanbanStore.closeModifModal();
};
</script>

<template>
  <Modal :show="isModalOpen" max-width="2xl" @close="closeModal">
    <div v-if="pedido" class="modal-padding">
      
      <div class="modal-header">
        <h2 class="modal-title">Modificar Pedido #{{ pedido.numero }}</h2>
        <button @click="closeModal" class="modal-close-btn">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <div class="modal-body">
        <div class="modif-placeholder">
          <i class="fas fa-edit fa-3x text-gray-600"></i>
          <p class="text-gray-400 mt-4">
            (Paso 3.9) - La lógica de modificación de pedidos (añadir/quitar items) es compleja y se implementará en una fase futura.
          </p>
          
          <div class="form-placeholder">
             <div class="form-group">
                <label>Añadir Item</label>
                <input type="text" placeholder="Buscar producto para añadir..." class="input-placeholder" disabled />
             </div>
             <div class="form-group">
                <label>Razón de la Modificación</label>
                <input type="text" placeholder="Ej: Se acabó el producto X" class="input-placeholder" disabled />
             </div>
             <button class="btn-placeholder" disabled>Guardar Cambios (Deshabilitado)</button>
          </div>
        </div>
      </div>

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

.modif-placeholder {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 300px;
  background: #0f1419;
  border-radius: 0.5rem;
  padding: 2rem;
  text-align: center;
}
.text-gray-600 { color: #4b5563; }
.text-gray-400 { color: #9ca3af; }
.mt-4 { margin-top: 1rem; }

.form-placeholder {
  width: 100%;
  margin-top: 1.5rem;
  display: flex;
  flex-direction: column;
  gap: 1rem;
  text-align: left;
}
.form-group label {
  font-size: 0.875rem;
  color: #94a3b8;
  margin-bottom: 0.25rem;
  display: block;
}
.input-placeholder {
  width: 100%;
  background: #2d3748;
  border: 1px solid #4a5568;
  color: #fff;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem;
  cursor: not-allowed;
}
.btn-placeholder {
  background: #374151;
  color: #9ca3af;
  border: none;
  padding: 0.75rem;
  border-radius: 0.5rem;
  margin-top: 1rem;
  cursor: not-allowed;
}
</style>