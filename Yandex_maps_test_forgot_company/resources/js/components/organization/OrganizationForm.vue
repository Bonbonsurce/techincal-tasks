<script setup lang="ts">
import { ref, watch } from 'vue';

import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';
import type { Organization } from '@/types';

const props = defineProps<{
    organization: Organization | null;
    saving: boolean;
    refreshing: boolean;
    canRefresh: boolean;
    error?: string | null;
}>();

const emit = defineEmits<{
    save: [url: string];
    refresh: [];
}>();

const url = ref(props.organization?.source_url ?? '');

watch(
    () => props.organization?.source_url,
    (value) => {
        if (value) {
            url.value = value;
        }
    },
);

function submit(): void {
    emit('save', url.value.trim());
}
</script>

<template>
    <section
        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6 dark:border-gray-800 dark:bg-gray-950"
    >
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                Ссылка на организацию
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Вставьте ссылку на карточку в Яндекс.Картах — мы сохраним её и
                подтянем отзывы.
            </p>
        </div>

        <form class="space-y-4" @submit.prevent="submit">
            <Input
                v-model="url"
                name="url"
                type="url"
                label="Ссылка"
                placeholder="https://yandex.ru/maps/org/..."
                hint="Подойдёт обычная ссылка на организацию или короткая."
                :error="error ?? undefined"
                required
            />

            <div class="flex flex-col gap-3 sm:flex-row">
                <Button
                    type="submit"
                    class="w-full sm:w-auto"
                    :loading="saving"
                >
                    Сохранить и загрузить
                </Button>
                <Button
                    v-if="canRefresh"
                    variant="secondary"
                    class="w-full sm:w-auto"
                    :loading="refreshing"
                    :disabled="saving"
                    @click="emit('refresh')"
                >
                    Обновить данные
                </Button>
            </div>
        </form>
    </section>
</template>
