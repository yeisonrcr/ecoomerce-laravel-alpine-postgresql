<script setup>
import { computed, ref, watch, nextTick } from 'vue';
import { useKanbanStore } from '@/stores/kanbanStore.js';
import Modal from '@/Components/Modal.vue';

// (HEMOS ELIMINADO TODAS LAS IMPORTACIONES DE 'leaflet' y 'leaflet-draw')

const kanbanStore = useKanbanStore();
const isModalOpen = computed(() => kanbanStore.isModalOpen);
const pedido = computed(() => kanbanStore.selectedPedido);

// (HEMOS ELIMINADO LAS REFERENCIAS AL MAPA)

// --- Formateadores (se mantienen) ---
const formatCurrency = (value) => {
  if (!value) value = 0;
  return parseFloat(value).toLocaleString('es-CR', {
    style: 'currency', currency: 'CRC', minimumFractionDigits: 0,
  });
};
const formatTimestamp = (ts) => {
  if (!ts) return 'N/A';
  return new Date(ts).toLocaleString('es-CR');
};

// (HEMOS ELIMINADO LA LÓGICA 'initMap' y 'watch')

// --- Lógica de Modales (se mantiene) ---
const closeModal = () => {
  kanbanStore.closeModal();
};

const clickChat = () => {
  kanbanStore.openChatModal();
};

const clickModif = () => {
  kanbanStore.openModifModal();
};

</script>

<template>
  <Modal :show="isModalOpen" max-width="4xl" @close="closeModal">
    <div v-if="pedido" class="modal-padding">
      
      <div class="modal-header">
        <h2 class="modal-title">Detalle del Pedido #{{ pedido.numero }}</h2>
        <button @click="closeModal" class="modal-close-btn">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <div class="modal-body">
        
        <div class="columna-items">
          <h3 class="col-title">Items del Pedido</h3>
          <ul class="item-list">
            <li v-for="item in pedido.items" :key="item.id">
              <span class="item-cantidad">{{ item.cantidad }}x</span>
              <span class="item-nombre">{{ item.nombre_snapshot }}</span>
              <span class="item-subtotal">{{ formatCurrency(item.subtotal) }}</span>
            </li>
          </ul>

          <div class="totales-summary">
            <div class="total-row">
              <span>Subtotal</span>
              <strong>{{ formatCurrency(pedido.total_original) }}</strong>
            </div>
            <div class="total-row">
              <span>Descuento</span>
              <strong>- {{ formatCurrency(pedido.descuento_aplicado) }}</strong>
            </div>
            <div class="total-row total-final">
              <span>Total Final</span>
              <strong>{{ formatCurrency(pedido.total_final) }}</strong>
            </div>
          </div>
        </div>

        <div class="columna-info">
          
          <h3 class="col-title">Información del Cliente</h3>
          <div class="info-grid">
            <div class="info-box">
              <span class="info-label">Teléfono</span>
              <span class="info-value">{{ pedido.telefono_cliente }}</span>
            </div>
            <div class="info-box">
              <span class="info-label">Método de Pago</span>
              <span class="info-value capitalize">{{ pedido.metodo_pago }}</span>
            </div>
            <div class="info-box">
              <span class="info-label">Tipo de Pedido</span>
              <span class="info-value capitalize">{{ pedido.tipo }}</span>
            </div>
             <div class="info-box">
              <span class="info-label">Hora de Entrada</span>
              <span class="info-value">{{ formatTimestamp(pedido.tiempo_entrada) }}</span>
            </div>
          </div>
          
          <template v-if="pedido.tipo === 'delivery'">
             <h3 class="col-title mt-4">Ubicación de Entrega</h3>
             <div class="info-box full-width">
              <span class="info-label">Descripción</span>
              <p class="info-value">{{ pedido.descripcion_ubicacion || 'Sin descripción.' }}</p>
            </div>
             <div class="info-box full-width">
              <span class="info-label">Coordenadas (Lat, Lng)</span>
              <p class="info-value">{{ pedido.ubicacion_lat }}, {{ pedido.ubicacion_long }}</p>
            </div>
          </template>

          <template v-if="pedido.tipo === 'mesa'">
             <h3 class="col-title mt-4">Ubicación</h3>
             <div class="info-box">
              <span class="info-label">Número de Mesa</span>
              <span class="info-value text-2xl">#{{ pedido.mesa_numero }}</span>
            </div>
          </template>
          
          <template v-if="pedido.tipo === 'pickup'">
             <h3 class="col-title mt-4">Tipo de Entrega</h3>
             <div class="info-box full-width">
              <span class="info-label">Retiro en Tienda</span>
              <p class="info-value">El cliente pasará a retirar el pedido.</p>
            </div>
          </template>

        </div>
      </div>

      <div class="modal-footer">
        <button @click="clickModif" class="btn btn-secondary">
          <i class="fas fa-edit"></i> Modificar Pedido
        </button>
        <button @click="clickChat" class="btn btn-primary">
          <i class="fas fa-comments"></i> Abrir Chat
        </button>
      </div>

    </div>
  </Modal>
</template>

<style scoped>
/* (Todos los estilos se mantienen igual) */
.modal-padding {
  padding: 1.5rem;
}
.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #2d3748;
  padding-bottom: 1rem;
}
.modal-title {
  font-size: 1.5rem;
  font-weight: 600;
  color: #fff;
}
.modal-close-btn {
  background: none;
  border: none;
  color: #94a3b8;
  font-size: 1.25rem;
  cursor: pointer;
  padding: 0.5rem;
  line-height: 1;
  transition: color 0.2s;
}
.modal-close-btn:hover {
  color: #fff;
}
.modal-body {
  padding-top: 1.5rem;
  display: grid;
  grid-template-columns: 1fr;
  gap: 2rem;
}

@media (min-width: 768px) {
  .modal-body {
    grid-template-columns: repeat(2, 1fr);
  }
}

.col-title {
  font-size: 1.125rem;
  font-weight: 500;
  color: #e2e8f0;
  margin-bottom: 1rem;
}

.item-list {
  list-style: none;
  padding: 0;
  margin: 0;
  max-height: 300px;
  overflow-y: auto;
  padding-right: 0.5rem;
  border: 1px solid #2d3748;
  border-radius: 0.5rem;
}
.item-list li {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem;
  border-bottom: 1px solid #2d3748;
}
.item-list li:last-child {
  border-bottom: none;
}
.item-cantidad {
  font-size: 0.875rem;
  font-weight: 600;
  color: #fff;
  background: #2d3748;
  border-radius: 0.25rem;
  padding: 0.1rem 0.4rem;
  flex-shrink: 0;
}
.item-nombre {
  flex-grow: 1;
  color: #e2e8f0;
}
.item-subtotal {
  color: #94a3b8;
  font-size: 0.875rem;
  flex-shrink: 0;
}

.totales-summary {
  margin-top: 1.5rem;
  border-top: 2px solid #2d3748;
  padding-top: 1.5rem;
}
.total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  color: #e2e8f0;
  font-size: 1rem;
  margin-bottom: 0.5rem;
}
.total-row.total-final {
  font-size: 1.25rem;
  font-weight: 700;
  color: #fff;
  margin-top: 1rem;
  border-top: 1px dashed #4a5568;
  padding-top: 1rem;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1rem;
}
.info-box {
  background: #2d3748;
  border-radius: 0.5rem;
  padding: 1rem;
}
.info-box.full-width {
  grid-column: span 2;
}
.info-label {
  display: block;
  font-size: 0.75rem;
  font-weight: 500;
  color: #94a3b8;
  margin-bottom: 0.25rem;
  text-transform: uppercase;
}
.info-value {
  display: block;
  font-size: 1rem;
  font-weight: 500;
  color: #fff;
  word-wrap: break-word; /* Para descripciones largas */
}
.capitalize {
  text-transform: capitalize;
}
.mt-4 {
  margin-top: 1.5rem;
}
.text-2xl {
  font-size: 1.5rem;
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
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  border: none;
  padding: 0.65rem 1.25rem;
  border-radius: 0.375rem;
  cursor: pointer;
  font-size: 0.875rem;
  font-weight: 600;
  transition: background-color 0.2s;
}
.btn-primary {
  background: #3b82f6;
  color: #fff;
}
.btn-primary:hover {
  background: #2563eb;
}
.btn-secondary {
  background: #4a5568;
  color: #e2e8f0;
}
.btn-secondary:hover {
  background: #6b7280;
}
</style>