import './bootstrap';
import '../css/app.css';
import '../css/fonts.css';

import { createApp, h, DefineComponent } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import AuthenticatedLayout from './Layouts/AuthenticatedLayout.vue';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import FontAwesomeIcon from '@/Layouts/font-awesome-icons';
import weekOfYear from 'dayjs/plugin/weekOfYear';
import CountryFlag from 'vue-country-flag-next';

import dayjs from 'dayjs';
import utc from 'dayjs/plugin/utc';
import timezone from 'dayjs/plugin/timezone';
import { usePermissions } from './Composables/usePermission';
const customEnglishLocale = {
    ...dayjs.Ls.en,
    weekStart: 1,
};

dayjs.extend(weekOfYear);
dayjs.locale('custom-en', customEnglishLocale);
dayjs.extend(utc);
dayjs.extend(timezone);

const appName = window.document.getElementsByTagName('title')[0]?.innerText || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: async (name) => {
        const page = await resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./Pages/**/*.vue')
        );

        if (
            !name.includes('Auth/') &&
            !name.includes('ExternalUserFile/') &&
            !name.includes('Invitation/') &&
            !name.includes('Gdpr/')
        ) {
            page.default.layout = page.default.layout || AuthenticatedLayout;
        }

        return page;
    },
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });
        const meta = document.createElement('meta');
        meta.name = 'naive-ui-style';
        document.head.appendChild(meta);
        el.classList.add('h-full');

        app.config.globalProperties.$can = (permission: string) => {
            const { userPermissions } = usePermissions();
            return userPermissions.value.includes(permission);
        };
        app.component('country-flag', CountryFlag);

        app.use(plugin).use(ZiggyVue).component('fa-icon', FontAwesomeIcon).mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
