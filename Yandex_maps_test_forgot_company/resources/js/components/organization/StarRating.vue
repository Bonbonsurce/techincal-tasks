<script setup lang="ts">
import { computed } from 'vue';

import { cn } from '@/lib/utils';

const props = withDefaults(
    defineProps<{
        value: number;
        size?: 'sm' | 'md';
    }>(),
    {
        size: 'sm',
    },
);

const stars = computed(() =>
    [1, 2, 3, 4, 5].map((star) => ({
        star,
        filled: star <= Math.round(props.value),
    })),
);
</script>

<template>
    <div class="inline-flex items-center gap-0.5" aria-hidden="true">
        <svg
            v-for="item in stars"
            :key="item.star"
            :class="
                cn(
                    size === 'md' ? 'h-5 w-5' : 'h-4 w-4',
                    item.filled
                        ? 'fill-amber-400 text-amber-400'
                        : 'fill-none text-gray-300 dark:text-gray-600',
                )
            "
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.5"
        >
            <path
                stroke-linejoin="round"
                d="M11.48 3.5a.56.56 0 011.04 0l2.12 5.1a.56.56 0 00.48.35l5.5.42c.5.04.7.66.32.99l-4.18 3.6a.56.56 0 00-.18.56l1.28 5.35c.12.49-.42.88-.85.62L12.3 17.7a.56.56 0 00-.6 0l-4.71 2.79c-.43.26-.97-.13-.85-.62l1.28-5.35a.56.56 0 00-.18-.56l-4.18-3.6c-.38-.33-.18-.95.32-.99l5.5-.42a.56.56 0 00.48-.35l2.12-5.1z"
            />
        </svg>
    </div>
</template>
