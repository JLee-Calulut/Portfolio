import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

const appName = 'John Lee Calulut';

createInertiaApp({
    title: (title) => (title ? `${title} — ${appName}` : `${appName} — Frontend / Backend Developer`),
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        // Follow whichever accent theme is active.
        color: (() => {
            const accent = getComputedStyle(document.documentElement)
                .getPropertyValue('--accent-500')
                .trim();
            return accent ? `rgb(${accent})` : '#f97316';
        })(),
    },
});
