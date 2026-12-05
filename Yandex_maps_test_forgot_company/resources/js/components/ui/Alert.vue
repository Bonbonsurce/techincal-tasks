<script setup lang="ts">
import { computed } from 'vue';

import { cn } from '@/lib/utils';

const props = withDefaults(
    defineProps<{
        variant?: 'error' | 'warning' | 'info' | 'success';
    }>(),
    {
        variant: 'info',
    },
);

const classes = computed(() =>
    cn('rounded-lg border px-4 py-3 text-sm', {
        'border-red-200 bg-red-50 text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300':
            props.variant === 'error',
        'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200':
            props.variant === 'warning',
        'border-indigo-200 bg-indigo-50 text-indigo-800 dark:border-indigo-900 dark:bg-indigo-950/40 dark:text-indigo-200':
            props.variant === 'info',
        'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200':
            props.variant === 'success',
    }),
);
</script>

<template>
    <div :class="classes" role="status">
        <slot />
    </div>
</template>
