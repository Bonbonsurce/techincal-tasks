import { computed, onUnmounted, ref } from 'vue';

import { ApiError, api, firstError } from '@/lib/api';
import type {
    Organization,
    ParseStatusPayload,
    Review,
    ReviewsPage,
} from '@/types';

const POLL_INTERVAL = 2500;

export function useOrganization() {
    const organization = ref<Organization | null>(null);
    const reviews = ref<Review[]>([]);
    const currentPage = ref(1);
    const lastPage = ref(1);
    const total = ref(0);
    const perPage = ref(50);

    const loading = ref(true);
    const saving = ref(false);
    const refreshing = ref(false);
    const reviewsLoading = ref(false);

    const error = ref<string | null>(null);
    const formError = ref<string | null>(null);
    const reviewsError = ref<string | null>(null);

    let pollTimer: number | null = null;

    const isParsing = computed(() => {
        const status = organization.value?.parse_status;

        return status === 'pending' || status === 'processing';
    });

    function stopPolling(): void {
        if (pollTimer !== null) {
            window.clearInterval(pollTimer);
            pollTimer = null;
        }
    }

    async function loadReviews(page = 1): Promise<void> {
        if (organization.value === null) {
            reviews.value = [];
            currentPage.value = 1;
            lastPage.value = 1;
            total.value = 0;

            return;
        }

        reviewsLoading.value = true;
        reviewsError.value = null;

        try {
            const payload = await api<ReviewsPage>(
                `/api/organization/reviews?page=${page}`,
            );

            reviews.value = payload.data;
            currentPage.value = payload.meta.current_page;
            lastPage.value = payload.meta.last_page;
            total.value = payload.meta.total;
            perPage.value = payload.meta.per_page;
        } catch (caught) {
            if (caught instanceof ApiError && caught.status === 404) {
                reviews.value = [];
                return;
            }

            reviewsError.value =
                caught instanceof ApiError
                    ? caught.message
                    : 'Не удалось загрузить отзывы.';
        } finally {
            reviewsLoading.value = false;
        }
    }

    async function loadOrganization(silent = false): Promise<void> {
        if (!silent) {
            loading.value = true;
        }

        error.value = null;

        try {
            const payload = await api<{ data: Organization | null }>(
                '/api/organization',
            );

            organization.value = payload.data;

            if (isParsing.value) {
                startPolling();
            }

            await loadReviews(currentPage.value || 1);
        } catch (caught) {
            error.value =
                caught instanceof ApiError
                    ? caught.message
                    : 'Не удалось загрузить организацию.';
        } finally {
            loading.value = false;
        }
    }

    async function pollStatus(): Promise<void> {
        try {
            const payload = await api<{ data: ParseStatusPayload }>(
                '/api/organization/parse-status',
            );
            const status = payload.data;

            if (organization.value === null) {
                return;
            }

            organization.value = {
                ...organization.value,
                parse_status: status.status,
                parse_progress: status.progress,
                parse_failure_reason: status.failure_reason,
                parse_error_message: status.error_message,
                last_parsed_at: status.last_parsed_at,
            };

            if (status.status === 'completed') {
                stopPolling();
                await loadOrganization(true);
            }

            if (status.status === 'failed') {
                stopPolling();
            }
        } catch {
            stopPolling();
        }
    }

    function startPolling(): void {
        stopPolling();
        void pollStatus();
        pollTimer = window.setInterval(() => {
            void pollStatus();
        }, POLL_INTERVAL);
    }

    async function saveLink(url: string): Promise<boolean> {
        saving.value = true;
        formError.value = null;

        try {
            const payload = await api<{ data: Organization }>(
                '/api/organization',
                {
                    method: 'PUT',
                    body: { url },
                },
            );

            organization.value = payload.data;
            reviews.value = [];
            startPolling();

            return true;
        } catch (caught) {
            if (caught instanceof ApiError) {
                formError.value =
                    firstError(caught.errors, 'url') ?? caught.message;
            } else {
                formError.value = 'Не удалось сохранить ссылку.';
            }

            return false;
        } finally {
            saving.value = false;
        }
    }

    async function refresh(): Promise<void> {
        refreshing.value = true;
        formError.value = null;

        try {
            const payload = await api<{ data: Organization }>(
                '/api/organization/refresh',
                { method: 'POST' },
            );

            organization.value = payload.data;
            startPolling();
        } catch (caught) {
            formError.value =
                caught instanceof ApiError
                    ? caught.message
                    : 'Не удалось запустить обновление.';
        } finally {
            refreshing.value = false;
        }
    }

    onUnmounted(() => {
        stopPolling();
    });

    return {
        organization,
        reviews,
        currentPage,
        lastPage,
        total,
        perPage,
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
    };
}
