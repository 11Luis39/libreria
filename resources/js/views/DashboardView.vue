<template>
    <AppLayout>
        <div class="dashboard">

            <!-- Encabezado de la página -->
            <header class="dashboard-header">
                <div class="dashboard-header-content">
                    <h1 class="dashboard-title">Panel principal</h1>
                    <p class="dashboard-subtitle">Resumen de tu librería</p>
                </div>
            </header>

            <!-- Cards de resumen -->
            <section class="dashboard-section">
                <h2 class="section-title">Resumen</h2>
                <div class="dashboard-cards">

                    <article class="dash-card dash-card--blue">
                        <div class="dash-card-icon">
                            <i class="pi pi-database"></i>
                        </div>
                        <div class="dash-card-info">
                            <p class="dash-card-label">Productos</p>
                            <p class="dash-card-value">0</p>
                        </div>
                    </article>

                    <article class="dash-card dash-card--gold">
                        <div class="dash-card-icon">
                            <i class="pi pi-box"></i>
                        </div>
                        <div class="dash-card-info">
                            <p class="dash-card-label">En stock</p>
                            <p class="dash-card-value">0</p>
                        </div>
                    </article>

                    <article class="dash-card dash-card--purple">
                        <div class="dash-card-icon">
                            <i class="pi pi-shopping-cart"></i>
                        </div>
                        <div class="dash-card-info">
                            <p class="dash-card-label">Ventas hoy</p>
                            <p class="dash-card-value">Bs. 0.00</p>
                        </div>
                    </article>

                    <article class="dash-card dash-card--orange">
                        <div class="dash-card-icon">
                            <i class="pi pi-exclamation-triangle"></i>
                        </div>
                        <div class="dash-card-info">
                            <p class="dash-card-label">Stock bajo</p>
                            <p class="dash-card-value">0</p>
                        </div>
                    </article>

                </div>
            </section>

            <!-- Tarjeta de bienvenida -->
            <section class="dashboard-section">
                <Card class="welcome-card">
                    <template #header>
                        <div class="welcome-card-header">
                            <div class="welcome-avatar">
                                <i class="pi pi-user"></i>
                            </div>
                            <div class="welcome-info">
                                <h3 class="welcome-title">Bienvenido, {{ authStore.user?.name }}</h3>
                                <p class="welcome-meta">
                                    {{ authStore.user?.role }}
                                    <span v-if="authStore.user?.location"> · {{ authStore.user.location.name }}</span>
                                </p>
                            </div>
                        </div>
                    </template>
                    <template #content>
                        <p class="welcome-text">
                            El sistema está funcionando correctamente. En los próximos módulos
                            agregaremos <strong>Inventario</strong>, <strong>Productos</strong>
                            y <strong>Punto de Venta</strong>.
                        </p>
                    </template>
                </Card>
            </section>

        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/views/AppLayout.vue';
import { useAuthStore } from '@/stores/auth';

const authStore = useAuthStore();
</script>

<style scoped>
.dashboard {
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
}

.dashboard-header {
    margin-bottom: 2rem;
}

.dashboard-header-content {
    margin-bottom: 0.25rem;
}

.dashboard-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e3970;
    letter-spacing: -0.02em;
    margin: 0 0 0.25rem;
    line-height: 1.2;
}

.dashboard-subtitle {
    font-size: 0.9375rem;
    color: #64748b;
    font-weight: 500;
    margin: 0;
}

.dashboard-section {
    margin-bottom: 2rem;
}

.section-title {
    font-size: 0.8125rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin: 0 0 1rem;
}

.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.25rem;
}

.dash-card {
    background: #fff;
    border-radius: 14px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
    border: 1px solid #e2e8f0;
    transition: box-shadow 0.2s ease, border-color 0.2s ease;
}

.dash-card:hover {
    box-shadow: 0 4px 12px rgba(30, 57, 112, 0.08);
    border-color: #cbd5e1;
}

.dash-card-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.dash-card--blue .dash-card-icon {
    background: #e8ecf5;
    color: #1e3970;
}

.dash-card--gold .dash-card-icon {
    background: #ccfbf1;
    color: #0d9488;
}

.dash-card--purple .dash-card-icon {
    background: #ede9fe;
    color: #5a4a8a;
}

.dash-card--orange .dash-card-icon {
    background: #e0f2f1;
    color: #0f766e;
}

.dash-card-label {
    font-size: 0.8125rem;
    color: #64748b;
    font-weight: 600;
    margin: 0 0 0.25rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.dash-card-value {
    font-size: 1.625rem;
    font-weight: 700;
    color: #1e3970;
    letter-spacing: -0.02em;
    margin: 0;
}

/* Tarjeta de bienvenida */
.welcome-card {
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
}

.welcome-card :deep(.p-card-header) {
    padding: 0;
}

.welcome-card :deep(.p-card-body) {
    padding: 1.25rem 1.5rem;
}

.welcome-card :deep(.p-card-content) {
    padding: 0;
}

.welcome-card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem 1.5rem 0;
}

.welcome-avatar {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: linear-gradient(135deg, #1e3970, #0d9488);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.welcome-info {
    min-width: 0;
}

.welcome-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: #1e293b;
    letter-spacing: -0.01em;
    margin: 0 0 0.2rem;
}

.welcome-meta {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 500;
    margin: 0;
}

.welcome-text {
    font-size: 0.9375rem;
    color: #475569;
    line-height: 1.6;
    margin: 0;
}
</style>
