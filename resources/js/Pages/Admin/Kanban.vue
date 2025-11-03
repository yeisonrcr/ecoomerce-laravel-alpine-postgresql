<script setup>
// Importar dependencias
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { onMounted, computed } from 'vue';
import { useKanbanStore } from '@/stores/kanbanStore.js'; // Store de Pinia
import PedidoCard from '@/Components/PedidoCard.vue'; // Componente Tarjeta
import draggable from 'vuedraggable'; // Librería Drag & Drop
import PedidoDetalleModal from '@/Components/PedidoDetalleModal.vue'; // Modales
import PedidoChatModal from '@/Components/PedidoChatModal.vue';
import PedidoModifModal from '@/Components/PedidoModifModal.vue';

// Definir el layout
defineOptions({ layout: AdminLayout });

// Inicializar el store
const kanbanStore = useKanbanStore();

// Crear 'computed' para enlazar al estado del store
// Usamos get/set para que vuedraggable pueda modificar el estado
const columnas = computed({
  get: () => kanbanStore.columnas,
  set: (value) => {
    kanbanStore.columnas = value; // Actualizar el store
  }
});
const isLoading = computed(() => kanbanStore.isLoading);
const error = computed(() => kanbanStore.error);
const totalPedidos = computed(() => kanbanStore.totalPedidosActivos);

// Cargar datos cuando el componente se monta
onMounted(() => {
  // Solo cargar si las columnas están vacías
  if (totalPedidos.value === 0) {
    kanbanStore.fetchKanbanData();
  }
});

// Función que se llama al soltar una tarjeta (evento @change)
const handleChange = (event, estadoDestino) => {
  // Solo nos interesa el evento 'added' (cuando entra a una *nueva* lista)
  if (event.added) {
    // Llamar a la acción del store para notificar al backend
    kanbanStore.movePedido(event, estadoDestino);
  }
};

// Función de ayuda para los títulos de las columnas
const getTituloColumna = (key) => {
  const titulos = {
    entrante: 'Nuevos (Entrante)',
    preparando: 'En Preparación',
    preparado: 'Listos para Entregar',
    en_camino: 'En Camino',
  };
  return titulos[key] || key;
};
</script>

<template>
  <div>
    <div class="page-header">
      <h1>Tablero Kanban</h1>
      <p>Gestiona los pedidos activos. Total: {{ totalPedidos }}</p>
    </div>

    <div v-if="error" class="error-box">
      <strong>Error:</strong> {{ error }}
      <button @click="kanbanStore.fetchKanbanData()" class="btn-retry">Recargar Tablero</button>
    </div>

    <div v-if="isLoading" class="loading-box">
      <div class="spinner"></div>
      <p>Cargando pedidos...</p>
    </div>

    <div v-if="!isLoading" class="kanban-board">
      
      <div 
        v-for="(pedidos, estado) in columnas" 
        :key="estado" 
        class="kanban-column"
      >
        <div class="column-header">
          <h3>{{ getTituloColumna(estado) }} ({{ pedidos.length }})</h3>
        </div>
        
        <draggable 
          class="column-content"
          :list="pedidos"         
          group="pedidos"         
          itemKey="id"
          tag="div"
          @change="(event) => handleChange(event, estado)"
        >
          <template #item="{ element: pedido }">
            <PedidoCard 
              :pedido="pedido" 
            />
          </template>

          <template #footer>
            <div v-if="pedidos.length === 0" class="empty-column-message">
              <p>Arrastra pedidos aquí.</p>
            </div>
          </template>
        </draggable>

      </div>
    </div>

    <PedidoDetalleModal />
    <PedidoChatModal />
    <PedidoModifModal />

  </div>
</template>

<style scoped>
/* Estilos del Kanban */
.page-header {
  margin-bottom: 2rem;
}
.page-header h1 {
  font-size: 2rem;
  font-weight: 700;
  color: #fff;
  margin: 0;
}
.page-header p {
  font-size: 1.125rem;
  color: #94a3b8;
  margin: 0;
}

/* Estilos de Carga y Error */
.loading-box, .error-box {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 4rem;
  background: #1a1f2e;
  border-radius: 0.75rem;
  color: #e2e8f0;
}
.error-box {
  background: #441c1c;
  color: #f8baba;
  border: 1px solid #dc2626;
}
.btn-retry {
  background: #3b82f6;
  color: #fff;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 0.375rem;
  cursor: pointer;
  margin-top: 1rem;
  transition: background 0.2s;
}
.btn-retry:hover {
  background: #2563eb;
}
.spinner {
  width: 40px;
  height: 40px;
  border: 4px solid #2d3748;
  border-top-color: #3b82f6;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin-bottom: 1rem;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}

/* Grilla del Kanban */
.kanban-board {
  display: grid;
  grid-template-columns: 1fr; /* 1 columna en móvil */
  gap: 1.5rem;
  width: 100%;
}
@media (min-width: 768px) {
  /* 2 columnas en tablet */
  .kanban-board {
    grid-template-columns: repeat(2, 1fr);
  }
}
@media (min-width: 1280px) {
  /* 4 columnas en desktop */
  .kanban-board {
    grid-template-columns: repeat(4, 1fr); 
  }
}

/* Columna */
.kanban-column {
  background: #1a1f2e;
  border-radius: 0.75rem;
  display: flex;
  flex-direction: column;
  overflow: hidden; /* Importante para bordes redondeados */
}
.column-header {
  padding: 1rem;
  border-bottom: 1px solid #2d3748;
}
.column-header h3 {
  color: #fff;
  font-weight: 600;
  margin: 0;
}

/* Contenido (área de drag-drop) */
.column-content {
  padding: 1rem;
  min-height: 300px;
  flex-grow: 1;
  transition: background-color 0.2s ease; 
}
.empty-column-message {
  color: #475569;
  text-align: center;
  padding-top: 2rem;
  font-style: italic;
  pointer-events: none; /* Para no interferir con el drop */
}

/* Clases de Vuedraggable */
.sortable-ghost {
  /* El placeholder de la tarjeta que estás arrastrando */
  opacity: 0.4;
  background: #2d3748;
  border: 2px dashed #3b82f6;
}
.sortable-chosen {
  /* La tarjeta que tienes agarrada */
  cursor: grabbing;
}
.sortable-drag .column-content {
  /* La columna donde puedes soltar */
  background-color: #1a2c47;
}
</style>