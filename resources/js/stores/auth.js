import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useAuthStore = defineStore('auth', () => {

    // State
    const user = ref(null);
    const token = ref(null);
    const loading = ref(false);

    // Getters
    const isAuthenticated = computed(() => !!token.value && !!user.value);
    const isAdmin = computed(() => user.value?.role_name === 'admin');
    const isCashier = computed(() => user.value?.role_name === 'cashier');

    const hasPermission = computed(() => (permission) => {
        if (!user.value?.permissions) return false;
        return user.value.permissions.includes(permission);
    });

    // Actions
    async function restoreSession() {
        const savedToken = localStorage.getItem('auth_token');

        if (savedToken) {
            token.value = savedToken;

            try {
                const response = await window.axios.get('/api/auth/user');
                user.value = response.data.user;
            } catch (error) {
                logout();
            }
        }
    }

    async function login(email, password) {
        loading.value = true;

        try {
            const response = await window.axios.post('/api/auth/login', {
                email,
                password,
            });

            token.value = response.data.token;
            user.value = response.data.user;

            localStorage.setItem('auth_token', token.value);

            return { success: true };

        } catch (error) {
            let message = 'Error al iniciar sesión.';

            if (error.response?.status === 422) {
                const errors = error.response.data.errors;
                message = errors?.email?.[0] || 'Credenciales incorrectas.';
            }

            return { success: false, message };

        } finally {
            loading.value = false;
        }
    }

    async function logout() {
        try {
            if (token.value) {
                await window.axios.post('/api/auth/logout');
            }
        } catch (error) {
            // Ignorar error
        } finally {
            token.value = null;
            user.value = null;
            localStorage.removeItem('auth_token');
        }
    }

    return {
        user,
        token,
        loading,
        isAuthenticated,
        isAdmin,
        isCashier,
        hasPermission,
        restoreSession,
        login,
        logout,
    };
});