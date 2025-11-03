import { defineStore } from 'pinia';
import axios from 'axios';

export const useMenuStore = defineStore('menu', {
  
  state: () => ({
    items: [],
    isLoading: false,
    error: null,
    isModalOpen: false,
    editingItem: null,
  }),

  actions: {
    async fetchItems() {
      this.isLoading = true;
      this.error = null;
      try {
        const response = await axios.get('/api/admin/menu');
        this.items = response.data;
      } catch (err) {
        console.error('Error cargando menú:', err);
        this.error = 'No se pudieron cargar los items del menú.';
      } finally {
        this.isLoading = false;
      }
    },

    openCreateModal() {
      this.editingItem = null;
      this.isModalOpen = true;
    },

    openEditModal(item) {
      this.editingItem = { ...item };
      this.isModalOpen = true;
    },

    closeModal() {
      this.isModalOpen = false;
      this.editingItem = null;
    },

    async deleteItem(item) {
      if (!confirm(`¿Seguro que quieres eliminar "${item.nombre}"?`)) {
        return;
      }

      try {
        await axios.delete('/api/admin/menu/' + item.id);
        this.fetchItems();
      } catch (err) {
        console.error('Error eliminando item:', err);
        alert('No se pudo eliminar el item.');
      }
    },
  },
});