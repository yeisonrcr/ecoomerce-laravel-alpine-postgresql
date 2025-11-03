import { defineStore } from 'pinia';
import axios from 'axios';

export const useConfigStore = defineStore('config', {
  
  state: () => ({
    configData: null,
    isLoading: true,
    error: null,
  }),

  actions: {
    async fetchConfig() {
      this.isLoading = true;
      this.error = null;
      try {
        const response = await axios.get('/api/admin/configuracion');
        this.configData = response.data;
      } catch (err) {
        console.error('Error cargando configuración:', err);
        this.error = 'No se pudo cargar la configuración.';
      } finally {
        this.isLoading = false;
      }
    },
  },
});