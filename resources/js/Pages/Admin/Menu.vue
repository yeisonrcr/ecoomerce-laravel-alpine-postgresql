<script setup>
// Importar Vue, el store de Menú, y componentes
import { onMounted, computed } from 'vue';
import { useMenuStore } from '@/stores/menuStore.js';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import MenuItemFormModal from '@/Components/MenuItemFormModal.vue';

// Definir layout
defineOptions({ layout: AdminLayout });

// Inicializar el store
const menuStore = useMenuStore();

// Crear referencias 'computed' al estado del store
const items = computed(() => menuStore.items);
const isLoading = computed(() => menuStore.isLoading);
const error = computed(() => menuStore.error);

// Cargar los items del menú cuando se monta la página
onMounted(() => {
  if (items.value.length === 0) {
    menuStore.fetchItems();
  }
});

// Función de ayuda para formatear moneda
const formatCurrency = (value) => {
  return `₡${parseFloat(value).toLocaleString('es-CR')}`;
};

// --- Acciones de la UI ---
// Llaman a las acciones del store

// Abrir modal para crear
const crearItem = () => {
  menuStore.openCreateModal();
};
// Abrir modal para editar
const editarItem = (item) => {
  menuStore.openEditModal(item);
};
// Llamar acción de eliminar
const eliminarItem = (item) => {
  menuStore.deleteItem(item);
};
</script>

<template>
  <div>
    <div class="page-header">
      <div class="header-text">
        <h1>Gestión de Menú</h1>
        <p>Crea, edita y elimina los productos de tu negocio.</p>
      </div>
      <button @click="crearItem" class="btn btn-primary">
        <i class="fas fa-plus"></i> Crear Nuevo Item
      </button>
    </div>

    <div v-if="isLoading" class="loading-box">
      <div class="spinner"></div>
      <p>Cargando menú...</p>
    </div>
    <div v-if="error" class="error-box">
      {{ error }}
      <button @click="menuStore.fetchItems()" class="btn-retry">Reintentar</button>
    </div>

    <div v-if="!isLoading && !error" class="table-container">
      <table>
        <thead>
          <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="items.length === 0">
            <td colspan="6" class="text-center">No se encontraron items en el menú.</td>
          </tr>
          <tr v-for="item in items" :key="item.id">
            <td>
              <img :src="item.imagen_url" :alt="item.nombre" class="item-imagen" />
            </td>
            <td>{{ item.nombre }}</td>
            <td>{{ item.categoria }}</td>
            <td>{{ formatCurrency(item.precio) }}</td>
            <td>
              <span :class="item.disponible ? 'status-disponible' : 'status-no-disponible'">
                {{ item.disponible ? 'Disponible' : 'Oculto' }}
              </span>
            </td>
            <td>
              <div class="action-buttons">
                <button @click="editarItem(item)" class="btn-action btn-edit" title="Editar">
                  <i class="fas fa-pencil-alt"></i>
                </button>
                <button @click="eliminarItem(item)" class="btn-action btn-delete" title="Eliminar">
                  <i class="fas fa-trash-alt"></i>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <MenuItemFormModal />

  </div>
</template>

<style scoped>
/* Estilos de la página de Menú */
.page-header {
  margin-bottom: 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 1rem;
}
.page-header h1 { font-size: 2rem; font-weight: 700; color: #fff; margin: 0; }
.page-header p { font-size: 1.125rem; color: #94a3b8; margin: 0;}
.btn {
  display: inline-flex; align-items: center; gap: 0.5rem; border: none;
  padding: 0.65rem 1.25rem; border-radius: 0.375rem; cursor: pointer;
  font-size: 0.875rem; font-weight: 600; transition: background-color 0.2s;
}
.btn-primary { background: #3b82f6; color: #fff; }
.btn-primary:hover { background: #2563eb; }

/* Estados de Carga y Error */
.loading-box, .error-box {
  display: flex; flex-direction: column; align-items: center; justify-content: center;
  padding: 4rem; background: #1a1f2e; border-radius: 0.75rem; color: #e2e8f0;
}
.error-box { background: #441c1c; color: #f8baba; border: 1px solid #dc2626; }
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

/* Estilos de la Tabla */
.table-container {
  width: 100%;
  overflow-x: auto;
  background: #1a1f2e;
  border: 1px solid #2d3748;
  border-radius: 0.75rem;
}
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  padding: 1rem 1.25rem;
  text-align: left;
  border-bottom: 1px solid #2d3748;
  color: #94a3b8;
  vertical-align: middle;
}
thead th {
  color: #e2e8f0;
  font-size: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  background: #23283b;
}
tbody tr:last-child td {
  border-bottom: none;
}
tbody tr:hover {
  background: #23283b;
}
td { color: #e2e8f0; }
.text-center { text-align: center; }

/* Estilos de celdas específicas */
.item-imagen {
  width: 50px;
  height: 50px;
  border-radius: 0.375rem;
  object-fit: cover;
  border: 1px solid #4a5568;
}
.status-disponible {
  background: rgba(34, 197, 94, 0.2);
  color: #4ade80;
  padding: 0.25rem 0.5rem;
  border-radius: 99px;
  font-size: 0.75rem;
  font-weight: 600;
}
.status-no-disponible {
  background: rgba(239, 68, 68, 0.2);
  color: #f87171;
  padding: 0.25rem 0.5rem;
  border-radius: 99px;
  font-size: 0.75rem;
  font-weight: 600;
}
.action-buttons {
  display: flex;
  gap: 0.5rem;
}
.btn-action {
  background: #2d3748;
  color: #94a3b8;
  border: none;
  width: 32px;
  height: 32px;
  border-radius: 0.375rem;
  cursor: pointer;
  transition: all 0.2s;
}
.btn-action.btn-edit:hover { background: #3b82f6; color: #fff; }
.btn-action.btn-delete:hover { background: #dc2626; color: #fff; }
</style>