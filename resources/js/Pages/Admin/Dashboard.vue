<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, onMounted } from 'vue';
import axios from 'axios';

defineOptions({ layout: AdminLayout });

// Estado reactivo (¡actualizado!)
const stats = ref({
  pedidosHoy: 0,
  ingresosHoy: 0,
  pedidosActivos: 0,
  totalPedidosListos: 0, // <-- NUEVO CAMPO
});
const isLoading = ref(true);
const error = ref(null);

const formatCurrency = (value) => {
  return `₡${parseFloat(value).toLocaleString('es-CR')}`;
};

onMounted(async () => {
  isLoading.value = true;
  error.value = null;
  try {
    // La llamada a la API es la misma, ahora trae el nuevo campo
    const response = await axios.get('/api/negocio/stats', {
        headers: { 'Accept': 'application/json' }
    });
    stats.value = response.data;
  } catch (err) {
    console.error("Error:", err);
    if (err.response && (err.response.status === 401 || err.response.status === 419)) {
         error.value = "Tu sesión ha expirado. Por favor, inicia sesión de nuevo.";
    } else {
         error.value = "No se pudieron cargar las estadísticas.";
    }
  } finally {
    isLoading.value = false;
  }
});
</script>

<template>
  <div class="dashboard">
    <div class="page-header">
      <h1>Dashboard</h1>
      <p>Vista general de tu negocio</p>
    </div>

    <div v-if="isLoading" class="loading">
      <div class="spinner"></div>
      <p>Cargando estadísticas...</p>
    </div>

    <div v-if="error" class="error-box">
      {{ error }}
    </div>

    <div v-if="!isLoading && !error" class="stats-grid">
      
      <div class="stat-card blue">
        <div class="stat-icon">
          <i class="fas fa-shopping-bag"></i>
        </div>
        <div class="stat-content">
          <h3>{{ stats.pedidosHoy }}</h3>
          <p>Pedidos de Hoy</p>
          <p class="stat-subtext">(Nuevos pedidos creados hoy)</p>
        </div>
      </div>

      <div class="stat-card yellow">
        <div class="stat-icon">
          <i class="fas fa-concierge-bell"></i>
        </div>
        <div class="stat-content">
          <h3>{{ stats.pedidosActivos }}</h3>
          <p>Pedidos Activos</p>
          <p class="stat-subtext">(Total de pedidos en el Kanban)</p>
        </div>
      </div>

      <div class="stat-card green">
        <div class="stat-icon">
          <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stat-content">
          <h3>{{ formatCurrency(stats.totalPedidosListos) }}</h3>
          <p>Dinero en Tránsito</p>
          <p class="stat-subtext">(Pedidos 'Listos' + 'En Camino')</p>
        </div>
      </div>

      <div class="stat-card purple">
        <div class="stat-icon">
          <i class="fas fa-check-circle"></i> </div>
        <div class="stat-content">
          <h3>{{ formatCurrency(stats.ingresosHoy) }}</h3>
          <p>Ingresos de Hoy</p>
          <p class="stat-subtext">(Pedidos creados hoy Y 'Entregados')</p>
        </div>
      </div>

    </div>
  </div>
</template>

<style scoped>
.dashboard {
  max-width: 1400px;
}
.page-header {
  margin-bottom: 2rem;
}
.page-header h1 {
  color: #fff;
  font-size: 2rem;
  font-weight: 700;
  margin: 0 0 0.5rem 0;
}
.page-header p {
  color: #94a3b8;
  margin: 0;
}
.loading {
  text-align: center;
  padding: 4rem;
}
.spinner {
  width: 50px;
  height: 50px;
  border: 4px solid #2d3748;
  border-top-color: #3b82f6;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 1rem;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}
.loading p {
  color: #94a3b8;
}
.error-box {
  background: #7f1d1d;
  border: 1px solid #991b1b;
  color: #fca5a5;
  padding: 1rem;
  border-radius: 0.5rem;
}
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
}
.stat-card {
  background: #1a1f2e;
  border: 1px solid #2d3748;
  border-radius: 0.75rem;
  padding: 1.5rem;
  display: flex;
  align-items: center;
  gap: 1.25rem;
  transition: transform 0.2s, box-shadow 0.2s;
}
.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}
.stat-icon {
  width: 60px;
  height: 60px;
  border-radius: 0.75rem;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  flex-shrink: 0;
}
.stat-card.blue .stat-icon {
  background: rgba(59, 130, 246, 0.2);
  color: #60a5fa;
}
.stat-card.green .stat-icon {
  background: rgba(34, 197, 94, 0.2);
  color: #4ade80;
}
.stat-card.yellow .stat-icon {
  background: rgba(251, 191, 36, 0.2);
  color: #fbbf24;
}
.stat-card.purple .stat-icon {
  background: rgba(168, 85, 247, 0.2);
  color: #a78bfa;
}
.stat-content h3 {
  color: #fff;
  font-size: 1.75rem;
  font-weight: 700;
  margin: 0 0 0.25rem 0;
}
.stat-content p {
  color: #e2e8f0; /* Color principal del label */
  margin: 0;
  font-size: 0.875rem;
  font-weight: 500;
}
/* Subtexto de aclaración */
.stat-subtext {
  color: #94a3b8 !important; /* Color secundario */
  font-size: 0.75rem !important;
  font-weight: 400 !important;
}
</style>