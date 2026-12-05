<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';

const { theme, toggleTheme } = useTheme();
</script>

<template>
    <button
        type="button"
        class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-gray-600 transition-colors hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800"
        :aria-label="
            theme === 'dark' ? 'Включить светлую тему' : 'Включить тёмную тему'
        "
        @click="toggleTheme"
    >
        <svg
            v-if="theme === 'dark'"
            class="h-5 w-5"
            viewBox="0 0 24 24"
            fill="none"
            aria-hidden="true"
        >
            <path
                d="M12 3v2M12 19v2M5.22 5.22l1.42 1.42M17.36 17.36l1.42 1.42M3 12h2M19 12h2M5.22 18.78l1.42-1.42M17.36 6.64l1.42-1.42"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
            />
            <circle
                cx="12"
                cy="12"
                r="4"
                stroke="currentColor"
                stroke-width="1.5"
            />
        </svg>
        <svg
            v-else
            class="h-5 w-5"
            viewBox="0 0 24 24"
            fill="none"
            aria-hidden="true"
        >
            <path
                d="M21 14.5A8.5 8.5 0 1114.5 3a6.5 6.5 0 007.5 11.5z"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linejoin="round"
            />
        </svg>
    </button>
</template>
