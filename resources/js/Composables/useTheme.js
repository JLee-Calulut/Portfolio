import { computed } from 'vue';
import { site } from '@/Data/site';

/**
 * Theme composable — convenient access to the design tokens and
 * site configuration used across components.
 *
 * `colors` mirrors the active theme. By default it reflects the static
 * fallback tokens; if the admin-rendered `<style>` is present, the raw
 * channel values are read from it so inline styles stay in sync with the
 * chosen theme at runtime.
 */
export function useTheme() {
    const rootVars = typeof document !== 'undefined'
        ? getComputedStyle(document.documentElement)
        : null;

    const channel = (name, fallback) => {
        if (rootVars) {
            const value = rootVars.getPropertyValue(name).trim();
            if (value) return value;
        }
        return fallback;
    };

    const colors = {
        background: `rgb(${channel('--ink', '5 5 5')})`,
        backgroundSoft: `rgb(${channel('--ink-soft', '17 17 17')})`,
        card: `rgb(${channel('--ink-card', '23 23 23')})`,
        border: `rgb(${channel('--ink-border', '38 38 38')})`,
        accent: `rgb(${channel('--accent-500', '249 115 22')})`,
        accentHover: `rgb(${channel('--accent-400', '251 146 60')})`,
        accentSoft: `rgb(${channel('--accent-300', '253 186 116')})`,
        accentStrong: `rgb(${channel('--accent-600', '234 88 12')})`,
        text: '#ffffff',
        textSecondary: '#a3a3a3',
    };

    const currentYear = computed(() => new Date().getFullYear());

    return { site, colors, currentYear };
}
