<template>
    <div class="login-page">
        <!-- Panel izquierdo: marca y fondo -->
        <div class="login-brand">
            <div class="login-brand-content">
                <div class="login-logo-wrap">
                    <img
                        v-if="logoLoaded"
                        src="/img/logo.png"
                        alt="Librería Escolar"
                        class="login-logo-img"
                    />
                    <div v-else class="login-logo-fallback">
                        <i class="pi pi-book"></i>
                    </div>
                </div>
                <h1 class="login-brand-title">Librería Escolar</h1>
                <p class="login-brand-subtitle">Sistema de Gestión de Inventario y Ventas</p>
                <div class="login-brand-decoration"></div>
            </div>
        </div>

        <!-- Panel derecho: formulario -->
        <div class="login-form-panel">
            <div class="login-form-box">
                <div class="login-form-header">
                    <h2 class="login-form-title">Iniciar sesión</h2>
                    <p class="login-form-desc">Ingresa tus credenciales para acceder</p>
                </div>

                <Message
                    v-if="errorMessage"
                    severity="error"
                    :closable="true"
                    @close="errorMessage = null"
                    class="login-message"
                >
                    {{ errorMessage }}
                </Message>

                <form class="login-form" @submit.prevent="handleLogin">
                    <div class="login-field">
                        <label for="email">Correo electrónico</label>
                        <InputGroup class="login-input-group">
                            <InputGroupAddon>
                                <i class="pi pi-envelope"></i>
                            </InputGroupAddon>
                            <InputText
                                id="email"
                                v-model="form.email"
                                type="email"
                                placeholder="ejemplo@libreria.local"
                                autocomplete="email"
                                :class="{ 'p-invalid': errors.email }"
                                @keyup.enter="handleLogin"
                            />
                        </InputGroup>
                        <small v-if="errors.email" class="login-error">{{ errors.email }}</small>
                    </div>

                    <div class="login-field">
                        <label for="password">Contraseña</label>
                        <InputGroup class="login-input-group">
                            <InputGroupAddon>
                                <i class="pi pi-lock"></i>
                            </InputGroupAddon>
                            <Password
                                id="password"
                                v-model="form.password"
                                placeholder="••••••••"
                                :feedback="false"
                                toggleMask
                                :class="{ 'p-invalid': errors.password }"
                                @keyup.enter="handleLogin"
                            />
                        </InputGroup>
                        <small v-if="errors.password" class="login-error">{{ errors.password }}</small>
                    </div>

                    <Button
                        type="submit"
                        label="Iniciar sesión"
                        icon="pi pi-sign-in"
                        iconPos="right"
                        class="login-btn btn-primary-custom"
                        :loading="authStore.loading"
                    />
                </form>

                <p class="login-footer-text">La Paz, Bolivia · 2025</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useAuthStore } from '@/stores/auth';
import { useRouter } from 'vue-router';

const authStore = useAuthStore();
const router = useRouter();

const form = ref({
    email: '',
    password: '',
});

const errors = ref({
    email: null,
    password: null,
});

const errorMessage = ref(null);
const logoLoaded = ref(false);

// Precarga del logo: si existe /img/logo.png se mostrará la imagen, si no el ícono
const logoImg = new Image();
logoImg.onload = () => { logoLoaded.value = true; };
logoImg.onerror = () => { logoLoaded.value = false; };
logoImg.src = '/img/logo.png';

function validateForm() {
    errors.value = { email: null, password: null };
    let isValid = true;

    if (!form.value.email?.trim()) {
        errors.value.email = 'El correo es obligatorio.';
        isValid = false;
    }

    if (!form.value.password) {
        errors.value.password = 'La contraseña es obligatoria.';
        isValid = false;
    }

    return isValid;
}

async function handleLogin() {
    if (!validateForm()) return;

    const result = await authStore.login(form.value.email, form.value.password);

    if (result.success) {
        router.push({ name: 'dashboard' });
    } else {
        errorMessage.value = result.message;
    }
}
</script>

<style scoped>
.login-page {
    min-height: 100vh;
    display: flex;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
}

/* Panel izquierdo */
.login-brand {
    flex: 1;
    background: linear-gradient(145deg, #1e3970 0%, #172d5a 45%, #122347 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem;
    position: relative;
    overflow: hidden;
}

.login-brand::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -30%;
    width: 80%;
    height: 150%;
    background: radial-gradient(ellipse, rgba(13, 148, 136, 0.15) 0%, transparent 70%);
    pointer-events: none;
}

.login-brand-content {
    position: relative;
    z-index: 1;
    text-align: center;
    max-width: 380px;
}

.login-logo-wrap {
    margin-bottom: 2rem;
}

.login-logo-img {
    max-width: 260px;
    max-height: 260px;
    width: auto;
    height: auto;
    object-fit: contain;
    filter: drop-shadow(0 8px 24px rgba(0, 0, 0, 0.2));
}

.login-logo-fallback {
    width: 120px;
    height: 120px;
    margin: 0 auto;
    border-radius: 24px;
    background: linear-gradient(135deg, rgba(13, 148, 136, 0.25), rgba(13, 148, 136, 0.1));
    border: 2px solid rgba(13, 148, 136, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-logo-fallback i {
    font-size: 3rem;
    color: #0d9488;
}

.login-brand-title {
    font-size: 2rem;
    font-weight: 700;
    color: #fff;
    letter-spacing: -0.02em;
    margin: 0 0 0.5rem;
    line-height: 1.2;
}

.login-brand-subtitle {
    font-size: 1rem;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.75);
    margin: 0;
    line-height: 1.5;
}

.login-brand-decoration {
    margin-top: 2.5rem;
    height: 3px;
    width: 60px;
    background: linear-gradient(90deg, transparent, #0d9488, transparent);
    margin-left: auto;
    margin-right: auto;
    border-radius: 2px;
}

/* Panel derecho */
.login-form-panel {
    width: 100%;
    max-width: 460px;
    background: #fafbfc;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    box-shadow: -4px 0 24px rgba(0, 0, 0, 0.06);
}

.login-form-box {
    width: 100%;
    max-width: 360px;
}

.login-form-header {
    margin-bottom: 2rem;
}

.login-form-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e3970;
    letter-spacing: -0.02em;
    margin: 0 0 0.35rem;
}

.login-form-desc {
    font-size: 0.9375rem;
    color: #64748b;
    margin: 0;
    font-weight: 500;
}

.login-message {
    margin-bottom: 1.25rem;
}

.login-form {
    display: flex;
    flex-direction: column;
    gap: 1.35rem;
}

.login-field label {
    display: block;
    font-size: 0.875rem;
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.5rem;
}

.login-input-group :deep(.p-inputtext) {
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    font-size: 0.9375rem;
}

.login-error {
    display: block;
    font-size: 0.8125rem;
    color: #dc2626;
    margin-top: 0.35rem;
}

.login-btn {
    margin-top: 0.5rem;
    font-weight: 600;
    font-size: 0.9375rem;
    padding: 0.75rem 1.25rem;
}

.login-footer-text {
    text-align: center;
    font-size: 0.8125rem;
    color: #94a3b8;
    margin: 2rem 0 0;
}

/* Botón primario */
:deep(.btn-primary-custom) {
    background: #1e3970 !important;
    border-color: #1e3970 !important;
}
:deep(.btn-primary-custom:hover) {
    background: #172d5a !important;
    border-color: #172d5a !important;
}

/* Responsive: una sola columna en móvil */
@media (max-width: 900px) {
    .login-page {
        flex-direction: column;
    }

    .login-brand {
        padding: 2rem 1.5rem;
        min-height: 220px;
    }

    .login-logo-img,
    .login-logo-fallback {
        max-width: 80px;
        max-height: 80px;
    }

    .login-logo-fallback {
        width: 80px;
        height: 80px;
    }

    .login-logo-fallback i {
        font-size: 2rem;
    }

    .login-brand-title {
        font-size: 1.5rem;
    }

    .login-brand-subtitle {
        font-size: 0.875rem;
    }

    .login-form-panel {
        max-width: none;
        padding: 2rem 1.5rem;
    }
}
</style>
