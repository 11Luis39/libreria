<template>
    <div class="app-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar" :class="{ collapsed: sidebarCollapsed }">

            <!-- Logo -->
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img
                        v-if="logoLoaded && !sidebarCollapsed"
                        src="/img/logo.png"
                        alt="Logo"
                        class="sidebar-logo-img"
                    />
                    <img
                        v-else-if="logoLoaded && sidebarCollapsed"
                        src="/img/logo.png"
                        alt="Logo"
                        class="sidebar-logo-img sidebar-logo-img--small"
                    />
                    <i v-else class="pi pi-book sidebar-logo-icon"></i>
                    <span v-if="!sidebarCollapsed" class="logo-text">Librería</span>
                </div>
                <button class="sidebar-toggle" @click="toggleSidebar">
                    <i :class="sidebarCollapsed ? 'pi pi-chevron-right' : 'pi pi-chevron-left'"></i>
                </button>
            </div>

            <!-- Menú de navegación -->
            <nav class="sidebar-nav">
                <ul>
                    <li v-for="item in menuItems" :key="item.name">
                        <router-link
                            :to="item.route"
                            :class="{ active: isActiveRoute(item.route) }"
                            :title="item.label"
                        >
                            <i :class="item.icon"></i>
                            <span v-if="!sidebarCollapsed">{{ item.label }}</span>
                        </router-link>
                    </li>
                </ul>
            </nav>

            <!-- Usuario en sidebar -->
            <div class="sidebar-user" v-if="!sidebarCollapsed">
                <div class="user-avatar">
                    {{ authStore.user?.name?.charAt(0) }}
                </div>
                <div class="user-info">
                    <p class="user-name">{{ authStore.user?.name }}</p>
                    <p class="user-role">{{ authStore.user?.role }}</p>
                </div>
            </div>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="main-content">

            <!-- NAVBAR -->
            <header class="navbar">
                <div class="navbar-left">
                    <button class="mobile-menu-btn" @click="toggleSidebar">
                        <i class="pi pi-bars"></i>
                    </button>
                    <h2 class="page-title">{{ currentPageTitle }}</h2>
                </div>

                <div class="navbar-right">
                    <!-- Ubicación -->
                    <div class="navbar-location" v-if="authStore.user?.location">
                        <i class="pi pi-map-marker"></i>
                        <span>{{ authStore.user.location.name }}</span>
                    </div>

                    <!-- Logout -->
                    <Button
                        icon="pi pi-sign-out"
                        severity="secondary"
                        text
                        rounded
                        aria-label="Cerrar sesión"
                        @click="handleLogout"
                    />
                </div>
            </header>

            <!-- CONTENIDO -->
            <main class="content-area">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();

const sidebarCollapsed = ref(false);
const logoLoaded = ref(false);

onMounted(() => {
    const img = new Image();
    img.onload = () => { logoLoaded.value = true; };
    img.onerror = () => { logoLoaded.value = false; };
    img.src = '/img/logo.png';
});

// Menú dinámico basado en permisos
const menuItems = computed(() => {
    const items = [];

    // Dashboard - siempre visible
    items.push({
        name: 'dashboard',
        label: 'Dashboard',
        icon: 'pi pi-home',
        route: '/',
    });

    // Inventario
    if (authStore.hasPermission('inventory.view')) {
        items.push({
            name: 'inventory',
            label: 'Inventario',
            icon: 'pi pi-database',
            route: '/inventario',
        });
    }

    // Productos
    if (authStore.hasPermission('products.view')) {
        items.push({
            name: 'products',
            label: 'Productos',
            icon: 'pi pi-box',
            route: '/productos',
        });
    }

    // Punto de Venta
    if (authStore.hasPermission('sales.create')) {
        items.push({
            name: 'pos',
            label: 'Punto de Venta',
            icon: 'pi pi-shopping-cart',
            route: '/pos',
        });
    }

    // Reportes
    if (authStore.hasPermission('reports.sales')) {
        items.push({
            name: 'reports',
            label: 'Reportes',
            icon: 'pi pi-chart-bar',
            route: '/reportes',
        });
    }

    // Configuración - solo admin
    if (authStore.isAdmin) {
        items.push({
            name: 'settings',
            label: 'Configuración',
            icon: 'pi pi-cog',
            route: '/configuracion',
        });
    }

    return items;
});

const currentPageTitle = computed(() => {
    const current = menuItems.value.find(item => item.route === route.path);
    return current ? current.label : 'Dashboard';
});

function toggleSidebar() {
    sidebarCollapsed.value = !sidebarCollapsed.value;
}

function isActiveRoute(routePath) {
    return route.path === routePath;
}

async function handleLogout() {
    await authStore.logout();
    router.push({ name: 'login' });
}
</script>

<style scoped>
.app-layout {
    display: flex;
    min-height: 100vh;
    background-color: #f1f5f9;
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: linear-gradient(180deg, #1e3970 0%, #172d5a 50%, #122347 100%);
    color: #fff;
    display: flex;
    flex-direction: column;
    transition: width 0.3s ease;
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    z-index: 100;
    overflow: hidden;
}

.sidebar.collapsed {
    width: 72px;
}

.sidebar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.25rem 1rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    min-height: 40px;
}

.sidebar-logo-img {
    height: 44px;
    width: auto;
    max-width: 220px;
    object-fit: contain;
}

.sidebar-logo-img--small {
    max-width: 40px;
    height: 32px;
}

.sidebar-logo-icon,
.sidebar-logo i {
    font-size: 1.5rem;
    color: #0d9488;
    flex-shrink: 0;
}

.logo-text {
    font-size: 1.1rem;
    font-weight: 700;
    color: #fff;
    white-space: nowrap;
}

.sidebar-toggle {
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: #94a3b8;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
}

.sidebar-toggle:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
}

.sidebar-nav {
    flex: 1;
    padding: 1rem 0.5rem;
    overflow-y: auto;
}

.sidebar-nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-nav li {
    margin-bottom: 2px;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.7rem 0.85rem;
    border-radius: 8px;
    text-decoration: none;
    color: #94a3b8;
    font-size: 0.9rem;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.sidebar-nav a:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #e2e8f0;
}

.sidebar-nav a.active {
    background: linear-gradient(135deg, #0d9488, #0f766e);
    color: #fff;
    font-weight: 600;
}

.sidebar-nav a i {
    font-size: 1.1rem;
    width: 20px;
    text-align: center;
    flex-shrink: 0;
}

.sidebar-user {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    margin-top: auto;
}

.user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #0d9488, #0f766e);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.95rem;
    color: #fff;
    flex-shrink: 0;
}

.user-info {
    overflow: hidden;
}

.user-name {
    font-size: 0.82rem;
    font-weight: 600;
    color: #e2e8f0;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-role {
    font-size: 0.7rem;
    color: #64748b;
    margin: 0;
}

/* CONTENIDO PRINCIPAL */
.main-content {
    flex: 1;
    margin-left: 240px;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    transition: margin-left 0.3s ease;
}

.sidebar.collapsed ~ .main-content {
    margin-left: 72px;
}

/* NAVBAR */
.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.85rem 1.5rem;
    background: #fff;
    border-bottom: 1px solid #e2e8f0;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    position: sticky;
    top: 0;
    z-index: 10;
}

.navbar-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.mobile-menu-btn {
    display: none;
    background: none;
    border: none;
    cursor: pointer;
    color: #64748b;
    font-size: 1.2rem;
    padding: 0.25rem;
}

.page-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #1e3970;
    margin: 0;
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.navbar-location {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.8rem;
    color: #64748b;
    background: #f1f5f9;
    padding: 0.35rem 0.7rem;
    border-radius: 6px;
}

.navbar-location i {
    color: #0d9488;
    font-size: 0.75rem;
}

/* CONTENIDO */
.content-area {
    flex: 1;
    padding: 1.5rem;
    overflow-y: auto;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar:not(.collapsed) {
        transform: translateX(0);
    }

    .main-content {
        margin-left: 0 !important;
    }

    .mobile-menu-btn {
        display: flex;
    }
}
</style>