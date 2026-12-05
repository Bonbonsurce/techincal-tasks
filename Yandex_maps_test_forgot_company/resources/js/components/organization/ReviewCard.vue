<script setup lang="ts">
import StarRating from '@/components/organization/StarRating.vue';
import { formatDate } from '@/lib/format';
import type { Review } from '@/types';

defineProps<{
    review: Review;
}>();
</script>

<template>
    <article
        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950"
    >
        <div
            class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between"
        >
            <div class="min-w-0">
                <p
                    class="truncate font-medium text-gray-900 dark:text-gray-100"
                >
                    {{ review.author }}
                </p>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                    {{ formatDate(review.published_at) }}
                </p>
            </div>
            <StarRating :value="review.rating" />
        </div>

        <p
            class="mt-4 text-sm leading-6 whitespace-pre-wrap text-gray-700 dark:text-gray-300"
        >
            {{ review.text || 'Без текста' }}
        </p>
    </article>
</template>
