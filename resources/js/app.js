import '../css/app.css';
import './bootstrap';

import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import { createPinia } from 'pinia';

const pinia = createPinia();

createInertiaApp({
  resolve: (name) => {
    const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
    let page = pages[`./Pages/${name}.vue`];
    
    if (page.default.layout === undefined && name.startsWith('Admin/')) {
      const AdminLayout = pages['./Layouts/AdminLayout.vue'];
      page.default.layout = AdminLayout?.default;
    }
    
    return page;
  },

  setup({ el, App, props, plugin }) {
    const app = createApp({ render: () => h(App, props) });
    
    app.use(plugin);
    app.use(pinia);
    app.mount(el);
  },

  // --- ¡ESTA ES LA CORRECCIÓN! ---
  // Cambiamos 'false' a 'true' para activar los eventos
  // que tu barra de progreso manual necesita para funcionar.
  progress: true,
});

// --- Tu Barra de Progreso Manual (Ahora funcionará) ---
let progressBar = null;

router.on('start', () => {
  if (!progressBar) {
    progressBar = document.createElement('div');
    progressBar.style.cssText = `
      position: fixed;
      top: 0;
      left: 0;
      height: 3px;
      background: #3b82f6;
      transition: width 0.3s ease;
      z-index: 9999;
      width: 0;
    `;
    document.body.appendChild(progressBar);
  }
  progressBar.style.width = '30%';
});

router.on('progress', (event) => {
  if (progressBar && event.detail.progress.percentage) {
    progressBar.style.width = `${event.detail.progress.percentage}%`;
  }
});

router.on('finish', () => {
  if (progressBar) {
    progressBar.style.width = '100%';
    setTimeout(() => {
      progressBar.remove();
      progressBar = null;
    }, 300);
  }
});