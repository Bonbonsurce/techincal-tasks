<script setup lang="ts">
import { computed } from 'vue';

import Button from '@/components/ui/Button.vue';

const props = defineProps<{
    currentPage: number;
    lastPage: number;
    total: number;
}>();

const emit = defineEmits<{
    change: [page: number];
}>();

const pages = computed(() => {
    const items: Array<number | 'ellipsis'> = [];

    for (let page = 1; page <= props.lastPage; page += 1) {
        const isEdge = page === 1 || page === props.lastPage;
        const isNear = Math.abs(page - props.currentPage) <= 1;

        if (isEdge || isNear) {
            items.push(page);
            continue;
        }

        const last = items[items.length - 1];

        if (last !== 'ellipsis') {
            items.push('ellipsis');
        }
    }

    return items;
});
</script>

<template>
    <nav
        v-if="lastPage > 1"
        class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
        aria-label="Страницы отзывов"
    >
        <p class="text-sm text-gray-500 dark:text-gray-400">
            Страница {{ currentPage }} из {{ lastPage }} · {{ total }} отзывов
        </p>

        <div class="flex items-center gap-2">
            <Button
                variant="secondary"
                size="sm"
                :disabled="currentPage <= 1"
                @click="emit('change', currentPage - 1)"
            >
                Назад
            </Button>

            <div class="hidden items-center gap-1 sm:flex">
                <template
                    v-for="(item, index) in pages"
                    :key="`${item}-${index}`"
                >
                    <span
                        v-if="item === 'ellipsis'"
                        class="px-1 text-sm text-gray-400"
                    >
                        …
                    </span>
                    <Button
                        v-else
                        :variant="
                            item === currentPage ? 'primary' : 'secondary'
                        "
                        size="sm"
                        class="min-w-9 px-2"
                        @click="emit('change', item)"
                    >
                        {{ item }}
                    </Button>
                </template>
            </div>

            <Button
                variant="secondary"
                size="sm"
                :disabled="currentPage >= lastPage"
                @click="emit('change', currentPage + 1)"
            >
                Дальше
            </Button>
        </div>
    </nav>
</template>
