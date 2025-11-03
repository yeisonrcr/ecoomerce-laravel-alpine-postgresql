<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const page = usePage();
const currentUrl = computed(() => page.url);

// --- LÓGICA DE NAVEGACIÓN (NUEVA) ---
// 1. Estado para el menú desplegable en móvil
const mobileMenuOpen = ref(false);

// 2. Definimos los enlaces de navegación en un solo lugar
const navLinks = [
  { name: 'Dashboard', href: '/admin/dashboard', icon: 'fa-tachometer-alt' },
  { name: 'Kanban', href: '/admin/kanban', icon: 'fa-columns' },
  { name: 'Menú', href: '/admin/menu', icon: 'fa-utensils' },
  { name: 'Configuración', href: '/admin/configuracion', icon: 'fa-cogs' },
];

// 3. Función 'isActive' (sin cambios, sigue siendo necesaria)
const isActive = (url) => {
  return currentUrl.value.startsWith(url);
};

// 4. Función de Logout (sin cambios, se usa en el topbar)
const logout = () => {
  router.post(route('admin.logout'));
};
</script>

<template>
  <div class="admin-layout">
    
    <header class="topbar">
      <div class="topbar-left">
        <Link href="/admin/dashboard" class="logo">
          Panel Admin
        </Link>
        
        <nav class="nav-desktop">
          <Link
            v-for="link in navLinks"
            :key="link.name"
            :href="link.href"
            class="nav-item"
            :class="{ active: isActive(link.href) }"
          >
            <i class="fas" :class="link.icon"></i>
            <span>{{ link.name }}</span>
          </Link>
        </nav>
      </div>

      <div class="topbar-right">
        <button @click="logout" class="logout-btn">
          <i class="fas fa-sign-out-alt"></i>
          <span>Cerrar Sesión</span>
        </button>

        <button @click="mobileMenuOpen = !mobileMenuOpen" class="mobile-toggle-btn">
          <i class="fas" :class="mobileMenuOpen ? 'fa-times' : 'fa-bars'"></i>
        </button>
      </div>
    </header>

    <Transition name="slide-fade">
      <div v-if="mobileMenuOpen" class="mobile-menu">
        <nav class="nav-mobile">
          <Link
            v-for="link in navLinks"
            :key="link.name"
            :href="link.href"
            class="mobile-nav-item"
            :class="{ active: isActive(link.href) }"
            @click="mobileMenuOpen = false" 
          >
            <i class="fas" :class="link.icon"></i>
            <span>{{ link.name }}</span>
          </Link>
          
          <hr class="mobile-divider" />
          
          <button @click="logout" class="mobile-logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Cerrar Sesión</span>
          </button>
        </nav>
      </div>
    </Transition>
    
    <main class="content">
      <slot />
    </main>

  </div>
</template>

<style scoped>
/* Transición para el menú móvil */
.slide-fade-enter-active {
  transition: all 0.3s ease-out;
}
.slide-fade-leave-active {
  transition: all 0.3s cubic-bezier(1, 0.5, 0.8, 1);
}
.slide-fade-enter-from,
.slide-fade-leave-to {
  transform: translateY(-20px);
  opacity: 0;
}

.admin-layout {
  display: flex;
  flex-direction: column; /* Cambiado a columna */
  min-height: 100vh;
  background: #0f1419;
}

/* --- Topbar (Barra Superior) --- */
.topbar {
  height: 64px;
  background: #1a1f2e;
  border-bottom: 1px solid #2d3748;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 1.5rem;
  position: sticky;
  top: 0;
  z-index: 1000;
  flex-shrink: 0;
}

.topbar-left {
  display: flex;
  align-items: center;
  gap: 2rem;
}

.logo {
  color: #fff;
  font-size: 1.25rem;
  font-weight: 600;
  margin: 0;
  text-decoration: none;
}

/* Navegación de Desktop */
.nav-desktop {
  display: none; /* Oculto por defecto (mobile-first) */
}
@media (min-width: 768px) {
  .nav-desktop {
    display: flex; /* Visible en desktop */
    gap: 0.5rem;
  }
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  color: #94a3b8;
  text-decoration: none;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  font-weight: 500;
  transition: all 0.2s;
}
.nav-item:hover {
  background: #2d3748;
  color: #fff;
}
.nav-item.active {
  background: #3b82f6;
  color: #fff;
}
.nav-item i {
  font-size: 1rem;
}

.topbar-right {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.logout-btn {
  display: none; /* Oculto en móvil */
  align-items: center;
  gap: 0.5rem;
  background: #dc2626;
  color: #fff;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 0.375rem;
  cursor: pointer;
  font-size: 0.875rem;
  transition: background 0.2s;
}
.logout-btn:hover {
  background: #b91c1c;
}
@media (min-width: 768px) {
  .logout-btn {
    display: flex; /* Visible en desktop */
  }
}

/* Botón Hamburguesa */
.mobile-toggle-btn {
  background: none;
  border: none;
  color: #94a3b8;
  font-size: 1.25rem;
  cursor: pointer;
  padding: 0.5rem;
  transition: color 0.2s;
  z-index: 1100;
}
.mobile-toggle-btn:hover {
  color: #fff;
}
@media (min-width: 768px) {
  .mobile-toggle-btn {
    display: none; /* Oculto en desktop */
  }
}

/* Menú Desplegable Móvil */
.mobile-menu {
  position: sticky;
  top: 64px; /* Debajo del topbar */
  background: #1a1f2e;
  border-bottom: 1px solid #2d3748;
  z-index: 999;
  box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}
.nav-mobile {
  padding: 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}
.mobile-nav-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1rem;
  color: #94a3b8;
  text-decoration: none;
  border-radius: 0.375rem;
  font-size: 1rem;
  font-weight: 500;
  transition: all 0.2s;
}
.mobile-nav-item:hover {
  background: #2d3748;
  color: #fff;
}
.mobile-nav-item.active {
  background: #3b82f6;
  color: #fff;
}
.mobile-nav-item i {
  width: 20px;
}
.mobile-divider {
  border: 0;
  border-top: 1px solid #2d3748;
  margin: 0.5rem 0;
}
.mobile-logout-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  background: #dc2626;
  color: #fff;
  border: none;
  padding: 0.75rem 1rem;
  border-radius: 0.375rem;
  cursor: pointer;
  font-size: 1rem;
  font-weight: 500;
  transition: background 0.2s;
}
.mobile-logout-btn:hover {
  background: #b91c1c;
}
@media (min-width: 768px) {
  .mobile-menu {
    display: none; /* Oculto en desktop */
  }
}


/* Contenido Principal (Slot) */
.content {
  padding: 2rem;
  flex-grow: 1; /* Ocupa el espacio restante */
}
</style>