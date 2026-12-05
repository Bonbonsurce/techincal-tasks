<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

import ThemeToggle from '@/components/ui/ThemeToggle.vue';
import Button from '@/components/ui/Button.vue';
import { useAuth } from '@/composables/useAuth';

defineProps<{
    title: string;
}>();

const page = usePage();
const { logout, loading } = useAuth();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Head :title="title" />

    <div class="min-h-screen bg-gray-50 dark:bg-gray-950">
        <header
            class="sticky top-0 z-30 border-b border-gray-200 bg-white/80 backdrop-blur-sm dark:border-gray-800 dark:bg-gray-950/80"
        >
            <div
                class="mx-auto flex h-16 max-w-6xl items-center gap-3 px-4 sm:px-6 lg:px-8"
            >
                <p
                    class="text-lg font-bold tracking-tight text-indigo-600 dark:text-indigo-400"
                >
                    Карточки
                </p>

                <h1
                    class="hidden truncate text-sm font-medium text-gray-500 sm:block dark:text-gray-400"
                >
                    {{ title }}
                </h1>

                <div class="ml-auto flex items-center gap-2">
                    <div v-if="user" class="hidden text-right sm:block">
                        <p
                            class="text-sm font-medium text-gray-900 dark:text-gray-100"
                        >
                            {{ user.name }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ user.email }}
                        </p>
                    </div>

                    <ThemeToggle />

                    <Button
                        variant="ghost"
                        size="sm"
                        :loading="loading"
                        class="text-gray-600"
                        @click="logout"
                    >
                        Выйти
                    </Button>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <h1
                class="mb-6 text-2xl font-semibold tracking-tight text-gray-900 sm:hidden dark:text-gray-100"
            >
                {{ title }}
            </h1>
            <slot />
        </main>
    </div>
</template>
