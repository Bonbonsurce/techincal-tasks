<script setup lang="ts">
import { ref } from 'vue';

import GuestLayout from '@/components/layout/GuestLayout.vue';
import Alert from '@/components/ui/Alert.vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';
import { useAuth } from '@/composables/useAuth';

const email = ref('');
const password = ref('');
const remember = ref(false);

const { login, loading, error } = useAuth();

function submit(): void {
    void login({
        email: email.value,
        password: password.value,
        remember: remember.value,
    });
}
</script>

<template>
    <GuestLayout
        title="Вход"
        description="Войдите, чтобы подключить карточку организации и посмотреть отзывы."
    >
        <div
            class="rounded-xl border border-gray-200 bg-white p-6 shadow-md dark:border-gray-800 dark:bg-gray-950"
        >
            <form class="space-y-4" @submit.prevent="submit">
                <Alert v-if="error" variant="error">
                    {{ error }}
                </Alert>

                <Input
                    v-model="email"
                    name="email"
                    type="email"
                    label="Email"
                    autocomplete="email"
                    required
                />

                <Input
                    v-model="password"
                    name="password"
                    type="password"
                    label="Пароль"
                    autocomplete="current-password"
                    required
                />

                <label
                    class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400"
                >
                    <input
                        v-model="remember"
                        type="checkbox"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900"
                    />
                    Запомнить меня
                </label>

                <Button type="submit" class="w-full" :loading="loading">
                    Войти
                </Button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-gray-500 dark:text-gray-400">
            Демо-доступ:
            <span class="font-medium text-gray-700 dark:text-gray-300">
                test@example.com
            </span>
            /
            <span class="font-medium text-gray-700 dark:text-gray-300">
                password
            </span>
        </p>
    </GuestLayout>
</template>
