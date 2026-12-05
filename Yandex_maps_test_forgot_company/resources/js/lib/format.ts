export function formatDate(value: string): string {
    return new Intl.DateTimeFormat('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(value));
}

export function formatNumber(value: number): string {
    return new Intl.NumberFormat('ru-RU').format(value);
}

export function formatRating(value: string | number | null): string {
    if (value === null || value === '') {
        return '—';
    }

    return Number(value).toFixed(1);
}
