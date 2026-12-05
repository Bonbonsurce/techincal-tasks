import { router } from '@inertiajs/vue3';
import { ref } from 'vue';

import { ApiError, api } from '@/lib/api';
import type { User } from '@/types';

type LoginPayload = {
    email: string;
    password: string;
    remember: boolean;
};

export function useAuth() {
    const loading = ref(false);
    const error = ref<string | null>(null);

    async function login(payload: LoginPayload): Promise<void> {
        loading.value = true;
        error.value = null;

        try {
            await api<{ data: User }>('/api/auth/login', {
                method: 'POST',
                body: payload,
            });

            router.visit('/settings');
        } catch (caught) {
            error.value =
                caught instanceof ApiError
                    ? caught.message
                    : 'Не удалось войти. Попробуйте ещё раз.';
            loading.value = false;
        }
    }

    async function logout(): Promise<void> {
        loading.value = true;

        try {
            await api('/api/auth/logout', { method: 'POST' });
        } finally {
            router.visit('/login');
        }
    }

    return {
        loading,
        error,
        login,
        logout,
    };
}
