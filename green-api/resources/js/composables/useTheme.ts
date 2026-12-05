import { onMounted, ref } from 'vue';

export type Theme = 'light' | 'dark';

const STORAGE_KEY = 'theme';

function prefersDark(): boolean {
    return window.matchMedia('(prefers-color-scheme: dark)').matches;
}

function resolveTheme(): Theme {
    const stored = window.localStorage.getItem(STORAGE_KEY);

    if (stored === 'light' || stored === 'dark') {
        return stored;
    }

    return prefersDark() ? 'dark' : 'light';
}

function applyTheme(theme: Theme): void {
    document.documentElement.classList.toggle('dark', theme === 'dark');
}

export function useTheme() {
    const theme = ref<Theme>('light');

    function setTheme(next: Theme): void {
        theme.value = next;
        window.localStorage.setItem(STORAGE_KEY, next);
        applyTheme(next);
    }

    function toggleTheme(): void {
        setTheme(theme.value === 'dark' ? 'light' : 'dark');
    }

    onMounted(() => {
        setTheme(resolveTheme());
    });

    return {
        theme,
        toggleTheme,
    };
}
