import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"IBM Plex Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"IBM Plex Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                ink: {
                    950: '#0f1115',
                    900: '#161a20',
                    800: '#1c212a',
                    700: '#2a2f38',
                    500: '#4a5160',
                },
                paper: {
                    100: '#e8e9ec',
                    400: '#9096a3',
                },
                status: {
                    aberto: '#e0a730',
                    andamento: '#4c8dff',
                    resolvido: '#3ecf8e',
                    fechado: '#6b7280',
                },
                priority: {
                    baixa: '#3ecf8e',
                    media: '#e0a730',
                    alta: '#ef4444',
                },
            },
        },
    },

    plugins: [forms],
};
