<script setup lang="ts">
import ReviewCard from '@/components/organization/ReviewCard.vue';
import ReviewPagination from '@/components/organization/ReviewPagination.vue';
import Alert from '@/components/ui/Alert.vue';
import Spinner from '@/components/ui/Spinner.vue';
import type { Review } from '@/types';

defineProps<{
    reviews: Review[];
    loading: boolean;
    error?: string | null;
    currentPage: number;
    lastPage: number;
    total: number;
    isParsing: boolean;
}>();

const emit = defineEmits<{
    page: [page: number];
}>();
</script>

<template>
    <section class="space-y-4">
        <div class="flex items-end justify-between gap-3">
            <div>
                <h2
                    class="text-lg font-semibold text-gray-900 dark:text-gray-100"
                >
                    Отзывы
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    По 50 отзывов на страницу, без перезагрузки.
                </p>
            </div>
        </div>

        <Alert v-if="error" variant="error">
            {{ error }}
        </Alert>

        <div v-if="loading" class="space-y-3">
            <div
                v-for="item in 3"
                :key="item"
                class="h-32 animate-pulse rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-950"
            />
            <Spinner label="Загружаем отзывы" />
        </div>

        <div
            v-else-if="reviews.length === 0"
            class="rounded-xl border border-dashed border-gray-300 px-6 py-16 text-center dark:border-gray-700"
        >
            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                {{ isParsing ? 'Отзывы ещё загружаются' : 'Отзывов пока нет' }}
            </p>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                {{
                    isParsing
                        ? 'Как только парсинг закончится, список появится здесь.'
                        : 'После успешной загрузки карточки отзывы отобразятся на этой странице.'
                }}
            </p>
        </div>

        <div v-else class="space-y-3">
            <ReviewCard
                v-for="review in reviews"
                :key="review.id"
                :review="review"
            />

            <ReviewPagination
                :current-page="currentPage"
                :last-page="lastPage"
                :total="total"
                @change="emit('page', $event)"
            />
        </div>
    </section>
</template>
