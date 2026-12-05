<script setup lang="ts">
import { onMounted } from 'vue';

import AppLayout from '@/components/layout/AppLayout.vue';
import OrganizationForm from '@/components/organization/OrganizationForm.vue';
import OrganizationStats from '@/components/organization/OrganizationStats.vue';
import ParseStatusBanner from '@/components/organization/ParseStatusBanner.vue';
import ReviewList from '@/components/organization/ReviewList.vue';
import Alert from '@/components/ui/Alert.vue';
import Spinner from '@/components/ui/Spinner.vue';
import { useOrganization } from '@/composables/useOrganization';

const {
    organization,
    reviews,
    currentPage,
    lastPage,
    total,
    loading,
    saving,
    refreshing,
    reviewsLoading,
    error,
    formError,
    reviewsError,
    isParsing,
    loadOrganization,
    loadReviews,
    saveLink,
    refresh,
} = useOrganization();

onMounted(() => {
    void loadOrganization();
});

async function onPage(page: number): Promise<void> {
    await loadReviews(page);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<template>
    <AppLayout title="Настройки">
        <div class="space-y-6">
            <Alert v-if="error" variant="error">
                {{ error }}
            </Alert>

            <div
                v-if="loading"
                class="rounded-xl border border-gray-200 bg-white px-6 py-16 dark:border-gray-800 dark:bg-gray-950"
            >
                <Spinner label="Загружаем настройки" />
            </div>

            <template v-else>
                <OrganizationForm
                    :organization="organization"
                    :saving="saving"
                    :refreshing="refreshing"
                    :can-refresh="organization !== null && !isParsing"
                    :error="formError"
                    @save="saveLink"
                    @refresh="refresh"
                />

                <template v-if="organization">
                    <div class="space-y-2">
                        <div
                            v-if="organization.name"
                            class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between"
                        >
                            <div>
                                <p
                                    class="text-xs font-medium tracking-wide text-gray-500 uppercase dark:text-gray-400"
                                >
                                    Организация
                                </p>
                                <h2
                                    class="text-xl font-semibold text-gray-900 dark:text-gray-100"
                                >
                                    {{ organization.name }}
                                </h2>
                            </div>
                            <a
                                :href="organization.source_url"
                                target="_blank"
                                rel="noreferrer"
                                class="text-sm font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400"
                            >
                                Открыть на Яндекс.Картах
                            </a>
                        </div>

                        <ParseStatusBanner :organization="organization" />
                    </div>

                    <OrganizationStats :organization="organization" />

                    <ReviewList
                        :reviews="reviews"
                        :loading="reviewsLoading"
                        :error="reviewsError"
                        :current-page="currentPage"
                        :last-page="lastPage"
                        :total="total"
                        :is-parsing="isParsing"
                        @page="onPage"
                    />
                </template>

                <div
                    v-else
                    class="rounded-xl border border-dashed border-gray-300 px-6 py-16 text-center dark:border-gray-700"
                >
                    <p
                        class="text-lg font-semibold text-gray-900 dark:text-gray-100"
                    >
                        Карточка ещё не подключена
                    </p>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Сохраните ссылку выше — рейтинг, оценки и отзывы
                        появятся после парсинга.
                    </p>
                </div>
            </template>
        </div>
    </AppLayout>
</template>
