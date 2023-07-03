import './bootstrap';
import '../css/app.css';
import '../css/fonts.css';

import { createApp, h, DefineComponent } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy/dist/vue.m';

const appName = window.document.getElementsByTagName('title')[0]?.innerText || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob<DefineComponent>('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });
        const meta = document.createElement('meta');
        meta.name = 'naive-ui-style';
        document.head.appendChild(meta);
        app.config.globalProperties.$filters = {
            diffForHumans(date: string | null) {
                if (!date) {
                    return 'N/A';
                }
                return new Date(date).toLocaleString();
            },
        };
        app.use(plugin).use(ZiggyVue, Ziggy).mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
