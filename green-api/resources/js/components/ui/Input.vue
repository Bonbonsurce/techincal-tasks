<script setup lang="ts">
import { computed, useId } from 'vue';

import { cn } from '@/lib/utils';

const model = defineModel<string>({ default: '' });

const props = withDefaults(
    defineProps<{
        label?: string;
        name?: string;
        type?: string;
        error?: string;
        hint?: string;
        placeholder?: string;
        autocomplete?: string;
        required?: boolean;
        disabled?: boolean;
    }>(),
    {
        label: undefined,
        name: undefined,
        type: 'text',
        error: undefined,
        hint: undefined,
        placeholder: undefined,
        autocomplete: undefined,
        required: false,
        disabled: false,
    },
);

const generatedId = useId();
const inputId = computed(() => props.name ?? generatedId);
</script>

<template>
    <div class="space-y-1.5">
        <label
            v-if="label"
            :for="inputId"
            class="block text-sm font-medium text-gray-700 dark:text-gray-300"
        >
            {{ label }}
        </label>
        <input
            :id="inputId"
            v-model="model"
            :name="name"
            :type="type"
            :placeholder="placeholder"
            :autocomplete="autocomplete"
            :required="required"
            :disabled="disabled"
            :aria-invalid="error ? true : undefined"
            :class="
                cn(
                    'h-11 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-900',
                    'placeholder:text-gray-400',
                    'transition-colors',
                    'focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20',
                    'disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-gray-500',
                    'dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100 dark:placeholder:text-gray-500',
                    'dark:focus:border-indigo-400 dark:focus:ring-indigo-400/20',
                    error &&
                        'border-red-500 focus:border-red-500 focus:ring-red-500/20 dark:border-red-500',
                )
            "
        />
        <p
            v-if="hint && !error"
            class="text-sm text-gray-500 dark:text-gray-400"
        >
            {{ hint }}
        </p>
        <p v-if="error" class="text-sm text-red-600 dark:text-red-400">
            {{ error }}
        </p>
    </div>
</template>
