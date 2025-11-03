<script setup>
import { computed, onMounted, onUnmounted, watch } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    maxWidth: {
        type: String,
        default: '2xl',
    },
    closeable: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['close']);

watch(
    () => props.show,
    () => {
        if (props.show) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = null;
        }
    }
);

const close = () => {
    if (props.closeable) {
        emit('close');
    }
};

const closeOnEscape = (e) => {
    if (e.key === 'Escape' && props.show) {
        close();
    }
};

onMounted(() => document.addEventListener('keydown', closeOnEscape));
onUnmounted(() => document.removeEventListener('keydown', closeOnEscape));

const maxWidthClass = computed(() => {
    return {
        sm: 'sm:max-w-sm',
        md: 'sm:max-w-md',
        lg: 'sm:max-w-lg',
        xl: 'sm:max-w-xl',
        '2xl': 'sm:max-w-2xl',
        '4xl': 'sm:max-w-4xl',
    }[props.maxWidth];
});
</script>

<template>
    <Teleport to="body">
        <Transition leave-active-class="duration-200">
            <div v-show="show" class="modal-wrapper" scroll-region>
                
                <Transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="ease-in duration-200"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div v-show="show" class="modal-overlay" @click="close" />
                </Transition>

                <Transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    enter-to-class="opacity-100 translate-y-0 sm:scale-100"
                    leave-active-class="ease-in duration-200"
                    leave-from-class="opacity-100 translate-y-0 sm:scale-100"
                    leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                >
                    <div
                        v-show="show"
                        class="modal-content-container"
                        :class="maxWidthClass"
                    >
                        <slot v-if="show" />
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
/* Contenedor principal del modal */
.modal-wrapper {
  position: fixed;
  inset: 0;
  overflow-y: auto;
  padding: 1.5rem;
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Fondo oscuro (Overlay) */
.modal-overlay {
  position: fixed;
  inset: 0;
  background-color: rgba(15, 20, 25, 0.8);
  backdrop-filter: blur(4px);
  transition-property: opacity;
  /* --- INICIO DE LA CORRECCIÓN --- */
  z-index: 10; /* 1. Pone el overlay en la capa 10 */
  /* --- FIN DE LA CORRECCIÓN --- */
}

/* Contenedor del contenido (Formulario) */
.modal-content-container {
  margin-bottom: auto;
  margin-top: auto;
  width: 100%;
  background: #1a1f2e;
  border-radius: 0.75rem;
  overflow: hidden;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
  border: 1px solid #2d3748;
  transition-property: all;
  
  /* --- INICIO DE LA CORRECCIÓN --- */
  position: relative; /* 2. Necesario para que z-index funcione */
  z-index: 20;       /* 3. Pone el contenido en la capa 20 (encima del overlay) */
  /* --- FIN DE LA CORRECCIÓN --- */
  
  max-width: 80%;
}

/* Clases de Max-Width (sin cambios) */
.sm\:max-w-sm { max-width: 24rem; }
.sm\:max-w-md { max-width: 28rem; }
.sm\:max-w-lg { max-width: 32rem; }
.sm\:max-w-xl { max-width: 36rem; }
.sm\:max-w-2xl { max-width: 42rem; }
.sm\:max-w-4xl { max-width: 56rem; }

</style>