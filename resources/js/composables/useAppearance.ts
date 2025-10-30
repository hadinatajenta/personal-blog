import { ref } from 'vue';

type Appearance = 'light';

export function updateTheme() {
    if (typeof document === 'undefined') {
        return;
    }

    document.documentElement.classList.remove('dark');
}

export function initializeTheme() {
    updateTheme();
}

const appearance = ref<Appearance>('light');

export function useAppearance() {
    function updateAppearance(_: Appearance) {
        appearance.value = 'light';
        updateTheme();
    }

    return {
        appearance,
        updateAppearance,
    };
}
