import '../css/app.css';

import { createApp, Fragment, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import PrimeVue from 'primevue/config';
import { definePreset } from '@primeuix/themes';
import Aura from '@primeuix/themes/aura';
import ToastService from 'primevue/toastservice';
import ConfirmationService from 'primevue/confirmationservice';
import Ripple from 'primevue/ripple';
import Tooltip from 'primevue/tooltip';
import 'primeicons/primeicons.css';

import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Select from 'primevue/select';
import InputNumber from 'primevue/inputnumber';
import DatePicker from 'primevue/datepicker';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Dialog from 'primevue/dialog';
import Toast from 'primevue/toast';
import ConfirmDialog from 'primevue/confirmdialog';
import Tag from 'primevue/tag';
import Chip from 'primevue/chip';
import Card from 'primevue/card';
import Carousel from 'primevue/carousel';
import ToggleSwitch from 'primevue/toggleswitch';
import Rating from 'primevue/rating';
import Message from 'primevue/message';
import Divider from 'primevue/divider';
import Avatar from 'primevue/avatar';
import Badge from 'primevue/badge';
import Menu from 'primevue/menu';
import Drawer from 'primevue/drawer';
import Skeleton from 'primevue/skeleton';
import Paginator from 'primevue/paginator';
import ProgressBar from 'primevue/progressbar';
import Checkbox from 'primevue/checkbox';
import Password from 'primevue/password';
import FileUpload from 'primevue/fileupload';
import InputIcon from 'primevue/inputicon';
import IconField from 'primevue/iconfield';

import AstaEasterEgg from './Components/AstaEasterEgg.vue';
import Reveal from './Directives/reveal';

/**
 * Asta Seal — tanda tangan PT. ASTA BRATA TEKNOLOGI.
 * Ringkas, tidak mengubah tampilan, tersedia untuk kebutuhan debugging.
 */
const ASTA_CREATOR = Object.freeze({
    name: 'PT. ASTA BRATA TEKNOLOGI',
    monogram: 'AB',
    seal: 'Asta Seal',
    motto: 'Delapan penjuru, satu karya.',
    ...(typeof window !== 'undefined' ? window.__ASTA_CREATOR__ || {} : {}),
});

if (typeof window !== 'undefined') {
    window.Asta = ASTA_CREATOR;
}

const MeltechPreset = definePreset(Aura, {
    semantic: {
        primary: {
            50: '#eff6ff',
            100: '#dbeafe',
            200: '#bfdbfe',
            300: '#93c5fd',
            400: '#60a5fa',
            500: '#3b82f6',
            600: '#2563eb',
            700: '#1d4ed8',
            800: '#1e40af',
            900: '#1e3a8a',
            950: '#0b1b33',
        },
        colorScheme: {
            light: {
                primary: {
                    color: '{primary.600}',
                    contrastColor: '#ffffff',
                    hoverColor: '{primary.700}',
                    activeColor: '{primary.800}',
                },
                highlight: {
                    background: '{primary.50}',
                    focusBackground: '{primary.100}',
                    color: '{primary.800}',
                    focusColor: '{primary.900}',
                },
            },
        },
    },
});

const globalComponents = {
    Button, InputText, Textarea, Select, InputNumber, DatePicker, DataTable, Column,
    Dialog, Toast, ConfirmDialog, Tag, Chip, Card, Carousel, ToggleSwitch, Rating,
    Message, Divider, Avatar, Badge, Menu, Drawer, Skeleton, Paginator, ProgressBar,
    Checkbox, Password, FileUpload, InputIcon, IconField,
};

createInertiaApp({
    title: (title) => (title ? `${title} · Meltech Solusindo` : 'Meltech Solusindo'),
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });

        return pages[`./Pages/${name}.vue`];
    },
    setup({ el, App, props, plugin }) {
        const app = createApp({
            render: () => h(Fragment, null, [h(App, props), h(AstaEasterEgg)]),
        });

        app.use(plugin);
        app.use(PrimeVue, {
            theme: {
                preset: MeltechPreset,
                options: {
                    darkModeSelector: '.app-dark',
                    cssLayer: {
                        name: 'primevue',
                        order: 'theme, base, primevue',
                    },
                },
            },
            ripple: true,
        });
        app.use(ToastService);
        app.use(ConfirmationService);
        app.directive('ripple', Ripple);
        app.directive('tooltip', Tooltip);
        app.directive('reveal', Reveal);

        Object.entries(globalComponents).forEach(([name, component]) => {
            app.component(name, component);
        });

        app.mount(el);
    },
    progress: {
        color: '#2563eb',
    },
});

// Asta Seal — muncul sekali di konsol peramban, tidak menyentuh antarmuka.
console.log(
    '%c✦  ASTA SEAL',
    'font:700 13px/1 "Plus Jakarta Sans", system-ui, sans-serif;color:#f59e0b;letter-spacing:.28em;padding:6px 0',
);
console.log(
    '%cDibuat oleh PT. ASTA BRATA TEKNOLOGI\n%cDelapan penjuru, satu karya.',
    'color:#e2e8f0;font-weight:600;font-size:12px',
    'color:#94a3b8;font-size:11px',
);
