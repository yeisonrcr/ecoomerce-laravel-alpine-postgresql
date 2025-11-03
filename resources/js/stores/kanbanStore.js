import { defineStore } from 'pinia';
import axios from 'axios';

export const useKanbanStore = defineStore('kanban', {
  
  state: () => ({
    columnas: {
      entrante: [],
      preparando: [],
      preparado: [],
      en_camino: [],
    },
    isLoading: false,
    error: null,
    isModalOpen: false,
    selectedPedido: null,
    isChatModalOpen: false,
    isModifModalOpen: false,
  }),

  getters: {
    totalPedidosActivos: (state) => {
      return Object.values(state.columnas).reduce((total, columna) => total + columna.length, 0);
    },
  },

  actions: {
    async fetchKanbanData() {
      this.isLoading = true;
      this.error = null;
      try {
        const response = await axios.get('/api/negocio/kanban', {
          headers: { 'Accept': 'application/json' },
        });
        this.columnas = response.data;
      } catch (err) {
        console.error('Error cargando datos del Kanban:', err);
        this.error = 'No se pudieron cargar los pedidos. ' + (err.response?.data?.message || err.message);
      } finally {
        this.isLoading = false;
      }
    },

    async movePedido(event, nuevoEstado) {
      if (!event.added) return; 
      const pedidoMovido = event.added.element;
      if (pedidoMovido.estado === nuevoEstado) return;
      
      const pedidoId = pedidoMovido.id;
      const estadoAnterior = pedidoMovido.estado;
      pedidoMovido.estado = nuevoEstado;
      this.error = null;

      try {
        await axios.patch(`/api/pedido/${pedidoId}/cambiar-estado`, 
          { estado: nuevoEstado },
          { headers: { 'Accept': 'application/json' } }
        );
      } catch (err) {
        console.error(`Error al mover pedido ${pedidoId}:`, err);
        
        this.columnas[nuevoEstado] = this.columnas[nuevoEstado].filter(p => p.id !== pedidoId);
        const pedidoOriginal = this.columnas[estadoAnterior].find(p => p.id === pedidoId);
        if (!pedidoOriginal) {
          pedidoMovido.estado = estadoAnterior;
          this.columnas[estadoAnterior].push(pedidoMovido);
        }
        this.error = `Error al actualizar Pedido #${pedidoId}. Revirtiendo cambio.`;
      }
    },

    openModal(pedido) {
      this.selectedPedido = pedido;
      this.isModalOpen = true;
      this.isChatModalOpen = false;
      this.isModifModalOpen = false;
    },

    closeModal() {
      this.isModalOpen = false;
      setTimeout(() => {
        this.selectedPedido = null;
      }, 300); 
    },

    openChatModal() {
      if (!this.selectedPedido) return;
      this.isModalOpen = false;
      this.isChatModalOpen = true;
    },
    
    closeChatModal() {
      this.isChatModalOpen = false;
      this.isModalOpen = true;
    },
    
    openModifModal() {
      if (!this.selectedPedido) return;
      this.isModalOpen = false;
      this.isModifModalOpen = true;
    },
    
    closeModifModal() {
      this.isModifModalOpen = false;
      this.isModalOpen = true;
    },
  },
});