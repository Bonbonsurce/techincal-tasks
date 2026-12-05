<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import ThemeToggle from '@/components/ui/ThemeToggle.vue';

defineProps<{
    title: string;
    description?: string;
}>();
</script>

<template>
    <Head :title="title" />

    <div
        class="relative flex min-h-screen flex-col justify-center bg-gray-50 px-4 py-12 sm:px-6 lg:px-8 dark:bg-gray-950"
    >
        <div class="absolute top-4 right-4">
            <ThemeToggle />
        </div>

        <div class="mx-auto w-full max-w-md">
            <div class="mb-8 text-center">
                <p
                    class="text-2xl font-bold tracking-tight text-indigo-600 dark:text-indigo-400"
                >
                    Карточки
                </p>
                <h1
                    class="mt-6 text-2xl font-semibold text-gray-900 dark:text-gray-100"
                >
                    {{ title }}
                </h1>
                <p
                    v-if="description"
                    class="mt-2 text-sm text-gray-600 dark:text-gray-400"
                >
                    {{ description }}
                </p>
            </div>

            <slot />
        </div>
    </div>
</template>
