<script setup lang="ts">
import Alert from '@/components/ui/Alert.vue';
import type { Organization } from '@/types';

defineProps<{
    organization: Organization;
}>();
</script>

<template>
    <Alert v-if="organization.parse_status === 'pending'" variant="info">
        Ссылка сохранена. Ставим парсинг в очередь...
    </Alert>

    <Alert
        v-else-if="organization.parse_status === 'processing'"
        variant="info"
    >
        <div class="space-y-2">
            <p>Загружаем отзывы и рейтинг с Яндекс.Карт.</p>
            <div
                class="h-1.5 overflow-hidden rounded-full bg-indigo-100 dark:bg-indigo-950"
            >
                <div
                    class="h-full rounded-full bg-indigo-600 transition-all dark:bg-indigo-400"
                    :style="{
                        width: `${Math.max(organization.parse_progress, 8)}%`,
                    }"
                />
            </div>
        </div>
    </Alert>

    <Alert v-else-if="organization.parse_status === 'failed'" variant="error">
        {{
            organization.parse_error_message ??
            'Не удалось получить данные организации.'
        }}
    </Alert>
</template>
