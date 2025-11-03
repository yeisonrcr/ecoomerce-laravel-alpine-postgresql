<script setup>
import { computed } from 'vue';
import { useKanbanStore } from '@/stores/kanbanStore.js'; // <-- 1. IMPORTAR STORE

// 2. INICIALIZAR STORE
const kanbanStore = useKanbanStore();

const props = defineProps({
  pedido: {
    type: Object,
    required: true,
  },
});

// Formatea el total a moneda local (Colones)
const totalFormateado = computed(() => {
  if (props.pedido.total_final) {
    return parseFloat(props.pedido.total_final).toLocaleString('es-CR', {
      style: 'currency',
      currency: 'CRC',
      minimumFractionDigits: 0, // Sin decimales para colones
    });
  }
  return '₡0';
});

// Calcula el tiempo transcurrido desde que se creó el pedido
const tiempoTranscurrido = computed(() => {
  const ahora = new Date();
  const tiempoEntrada = new Date(props.pedido.tiempo_entrada);
  
  // Diferencia en minutos
  const diffMinutos = Math.round((ahora - tiempoEntrada) / (1000 * 60));

  if (diffMinutos < 60) {
    return `hace ${diffMinutos} min`;
  } else {
    const diffHoras = (diffMinutos / 60).toFixed(1);
    return `hace ${diffHoras} h`;
  }
});

// Define el ícono y el texto para el tipo de pedido
const tipoPedidoInfo = computed(() => {
  switch (props.pedido.tipo) {
    case 'delivery':
      return { icon: 'fa-motorcycle', text: 'Delivery' };
    case 'pickup':
      return { icon: 'fa-store', text: 'Pickup' };
    case 'mesa':
      return { icon: 'fa-chair', text: 'Mesa #' + props.pedido.mesa_numero };
    default:
      return { icon: 'fa-question-circle', text: props.pedido.tipo };
  }
});

// Define el color y el ícono para el método de pago
const metodoPagoInfo = computed(() => {
  switch (props.pedido.metodo_pago) {
    case 'efectivo':
      return { icon: 'fa-money-bill-wave', color: 'text-green-400' };
    case 'sinpe':
      return { icon: 'fa-mobile-alt', color: 'text-blue-400' };
    case 'datafono':
    case 'tarjeta':
      return { icon: 'fa-credit-card', color: 'text-yellow-400' };
    default:
      return { icon: 'fa-wallet', color: 'text-gray-400' };
  }
});

// 3. ACTUALIZAR FUNCIÓN
const abrirDetalles = () => {
  // En lugar de console.log, llama a la acción del store
  kanbanStore.openModal(props.pedido);
};
</script>

<template>
  <div class="pedido-card" @click="abrirDetalles">
    
    <div class="card-header">
      <strong class="numero-pedido">Pedido #{{ pedido.numero }}</strong>
      <span class="tiempo-transcurrido">{{ tiempoTranscurrido }}</span>
    </div>

    <div class="card-body">
      <div class="info-row">
        <span class="info-tag tipo-pedido" :title="tipoPedidoInfo.text">
          <i class="fas" :class="tipoPedidoInfo.icon"></i>
          <span>{{ tipoPedidoInfo.text }}</span>
        </span>
        
        <span class="info-tag metodo-pago" :title="`Paga con ${pedido.metodo_pago}`">
          <i class="fas" :class="[metodoPagoInfo.icon, metodoPagoInfo.color]"></i>
          <span :class="metodoPagoInfo.color">{{ pedido.metodo_pago }}</span>
        </span>
      </div>

      <div class="info-row total-row">
        <span class="total-pedido">{{ totalFormateado }}</span>
        <span class="total-items">
          {{ pedido.items.length }} {{ pedido.items.length === 1 ? 'item' : 'items' }}
        </span>
      </div>
    </div>

    <div class="card-alerts">
      <span v-if="pedido.pedido_grande" class="alert-tag alert-grande">
        <i class="fas fa-exclamation-triangle"></i> Pedido Grande
      </span>
      <span v-if="pedido.fue_modificado" class="alert-tag alert-modificado">
        <i class="fas fa-edit"></i> Modificado
      </span>
    </div>
  </div>
</template>

<style scoped>
/* Estilos de la Tarjeta de Pedido */
.pedido-card {
  background: #2d3748;
  border-radius: 0.5rem;
  margin-bottom: 1rem;
  border: 1px solid #4a5568;
  color: #94a3b8;
  cursor: pointer;
  transition: all 0.2s ease;
}
.pedido-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
  border-color: #3b82f6;
}

/* Header */
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem 1rem;
  border-bottom: 1px solid #4a5568;
}
.numero-pedido {
  color: #fff;
  font-size: 1.125rem;
  font-weight: 600;
}
.tiempo-transcurrido {
  font-size: 0.875rem;
  color: #60a5fa; /* Azul claro */
}

/* Cuerpo */
.card-body {
  padding: 1rem;
}

.info-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 0.5rem;
}
.info-row.total-row {
  margin-top: 1rem;
  padding-top: 0.75rem;
  border-top: 1px dashed #4a5568;
}

/* Etiquetas de información */
.info-tag {
  display: flex;
  align-items: center;
  gap: 0.35rem;
  font-size: 0.875rem;
  font-weight: 500;
  text-transform: capitalize;
}
.info-tag i {
  font-size: 0.8rem;
}
.info-tag.tipo-pedido {
  color: #e2e8f0; /* Texto más claro */
}
.info-tag.metodo-pago i {
  font-size: 1rem; /* Ícono de pago más grande */
}

/* Colores de texto (tomados de Tailwind) */
.text-green-400 { color: #4ade80; }
.text-blue-400 { color: #60a5fa; }
.text-yellow-400 { color: #facc15; }
.text-gray-400 { color: #9ca3af; }

/* Fila de total */
.total-pedido {
  font-size: 1.25rem;
  font-weight: 700;
  color: #fff;
}
.total-items {
  font-size: 0.875rem;
  color: #94a3b8;
}

/* Alertas */
.card-alerts {
  padding: 0 1rem 0.75rem;
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
}
.alert-tag {
  font-size: 0.75rem;
  font-weight: 600;
  padding: 0.25rem 0.5rem;
  border-radius: 99px; /* Píldora */
  display: flex;
  align-items: center;
  gap: 0.25rem;
}
.alert-tag.alert-grande {
  background: #fef3c7; /* Amarillo claro */
  color: #b45309; /* Amarillo oscuro */
}
.alert-tag.alert-modificado {
  background: #c7d2fe; /* Azul claro */
  color: #4338ca; /* Azul oscuro */
}
</style>