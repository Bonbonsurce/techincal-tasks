<script setup lang="ts">
import StarRating from '@/components/organization/StarRating.vue';
import { formatNumber, formatRating } from '@/lib/format';
import type { Organization } from '@/types';

defineProps<{
    organization: Organization;
}>();
</script>

<template>
    <section class="grid gap-4 sm:grid-cols-3">
        <article
            class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950"
        >
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                Средний рейтинг
            </p>
            <div class="mt-3 flex items-end justify-between gap-3">
                <p
                    class="text-3xl font-semibold tracking-tight text-gray-900 dark:text-gray-100"
                >
                    {{ formatRating(organization.rating) }}
                </p>
                <StarRating
                    :value="Number(organization.rating ?? 0)"
                    size="md"
                />
            </div>
        </article>

        <article
            class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950"
        >
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                Оценок
            </p>
            <p
                class="mt-3 text-3xl font-semibold tracking-tight text-gray-900 dark:text-gray-100"
            >
                {{ formatNumber(organization.ratings_count) }}
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Все оценки на карточке
            </p>
        </article>

        <article
            class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950"
        >
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                Отзывов
            </p>
            <p
                class="mt-3 text-3xl font-semibold tracking-tight text-gray-900 dark:text-gray-100"
            >
                {{ formatNumber(organization.reviews_count) }}
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Отзывы с текстом
            </p>
        </article>
    </section>
</template>
