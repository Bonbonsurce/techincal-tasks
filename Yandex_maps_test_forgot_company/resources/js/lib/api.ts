import { router } from '@inertiajs/vue3';

export class ApiError extends Error {
    constructor(
        public status: number,
        message: string,
        public code: string | null = null,
        public errors: Record<string, string[]> = {},
    ) {
        super(message);
        this.name = 'ApiError';
    }
}

function csrfToken(): string {
    const token = document.cookie
        .split('; ')
        .find((row) => row.startsWith('XSRF-TOKEN='))
        ?.split('=')[1];

    return token ? decodeURIComponent(token) : '';
}

type ApiOptions = Omit<RequestInit, 'body' | 'headers'> & {
    body?: unknown;
    headers?: Record<string, string>;
};

export async function api<T>(
    path: string,
    options: ApiOptions = {},
): Promise<T> {
    const { body, headers = {}, ...rest } = options;

    const response = await fetch(path, {
        ...rest,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': csrfToken(),
            ...(body !== undefined
                ? { 'Content-Type': 'application/json' }
                : {}),
            ...headers,
        },
        body: body === undefined ? undefined : JSON.stringify(body),
    });

    if (response.status === 204) {
        return undefined as T;
    }

    const payload = (await response.json().catch(() => ({}))) as {
        message?: string;
        code?: string;
        errors?: Record<string, string[]>;
    };

    if (response.status === 401 && path !== '/api/auth/login') {
        router.visit('/login');
    }

    if (!response.ok) {
        throw new ApiError(
            response.status,
            payload.message ?? 'Не удалось выполнить запрос.',
            payload.code ?? null,
            payload.errors ?? {},
        );
    }

    return payload as T;
}

export function firstError(
    errors: Record<string, string[]>,
    field: string,
): string | undefined {
    return errors[field]?.[0];
}
