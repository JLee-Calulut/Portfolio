import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            colors: {
                // Portfolio design tokens. Every shade is resolved from a CSS
                // custom property (set in app.css as a fallback and overridden
                // at runtime by the active theme from the admin "Theme" page).
                ink: {
                    DEFAULT: 'rgb(var(--ink) / <alpha-value>)',
                    soft: 'rgb(var(--ink-soft) / <alpha-value>)',
                    card: 'rgb(var(--ink-card) / <alpha-value>)',
                    border: 'rgb(var(--ink-border) / <alpha-value>)',
                },
                // Accent scale (derived from the chosen accent color).
                accent: {
                    300: 'rgb(var(--accent-300) / <alpha-value>)',
                    400: 'rgb(var(--accent-400) / <alpha-value>)',
                    500: 'rgb(var(--accent-500) / <alpha-value>)',
                    600: 'rgb(var(--accent-600) / <alpha-value>)',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
            boxShadow: {
                glow: '0 0 40px -10px rgb(var(--accent-500) / 0.25)',
            },
        },
    },

    plugins: [forms],
};
