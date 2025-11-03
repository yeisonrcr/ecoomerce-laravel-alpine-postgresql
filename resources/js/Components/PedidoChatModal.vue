<script setup>
import { computed } from 'vue';
import { useKanbanStore } from '@/stores/kanbanStore.js';
import Modal from '@/Components/Modal.vue';

const kanbanStore = useKanbanStore();
const isModalOpen = computed(() => kanbanStore.isChatModalOpen);
const pedido = computed(() => kanbanStore.selectedPedido);

const closeModal = () => {
  kanbanStore.closeChatModal();
};
</script>

<template>
  <Modal :show="isModalOpen" max-width="lg" @close="closeModal">
    <div v-if="pedido" class="modal-padding">
      
      <div class="modal-header">
        <h2 class="modal-title">Chat con Pedido #{{ pedido.numero }}</h2>
        <button @click="closeModal" class="modal-close-btn">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <div class="modal-body">
        <div class="chat-placeholder">
          <i class="fas fa-comments fa-3x text-gray-600"></i>
          <p class="text-gray-400 mt-4">
            (Paso 3.8) - El chat en tiempo real se implementará en la Fase 4.
          </p>
          <div class="chat-history-placeholder">
            <div class="msg-cliente">Hola, ¿cuánto le falta a mi pedido?</div>
            <div class="msg-negocio">¡Hola! Ya casi está listo.</div>
          </div>
          <input type="text" placeholder="Escribe un mensaje..." class="chat-input-placeholder" disabled />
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

.chat-placeholder {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 300px;
  background: #0f1419;
  border-radius: 0.5rem;
  padding: 2rem;
}
.text-gray-600 { color: #4b5563; }
.text-gray-400 { color: #9ca3af; }
.mt-4 { margin-top: 1rem; }

.chat-history-placeholder {
  width: 100%;
  margin-top: 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}
.msg-cliente {
  background: #3b82f6; color: #fff; padding: 0.5rem 1rem;
  border-radius: 1rem; align-self: flex-start; max-width: 80%;
  word-wrap: break-word;
}
.msg-negocio {
  background: #2d3748; color: #e2e8f0; padding: 0.5rem 1rem;
  border-radius: 1rem; align-self: flex-end; max-width: 80%;
  word-wrap: break-word;
}
.chat-input-placeholder {
  margin-top: 1.5rem;
  width: 100%;
  background: #2d3748;
  border: 1px solid #4a5568;
  color: #fff;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem;
  cursor: not-allowed;
}
.chat-input-placeholder::placeholder { color: #4b5563; }
</style>