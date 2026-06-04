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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                sacco: {
                    50: '#eef2f7',
                    100: '#d5dde9',
                    200: '#afbed6',
                    300: '#8099bf',
                    400: '#5a78a8',
                    500: '#3d5d8c',
                    600: '#2d4a75',
                    700: '#1e3a5f',
                    800: '#152d4a',
                    900: '#0f1f33',
                    950: '#0a1422',
                },
                savings: {
                    50: '#ecfdf5',
                    100: '#d1fae5',
                    200: '#a7f3d0',
                    300: '#6ee7b7',
                    400: '#34d399',
                    500: '#10b981',
                    600: '#059669',
                    700: '#047857',
                    800: '#065f46',
                    900: '#064e3b',
                },
                loan: {
                    50: '#fffbeb',
                    100: '#fef3c7',
                    200: '#fde68a',
                    300: '#fcd34d',
                    400: '#fbbf24',
                    500: '#f59e0b',
                    600: '#d97706',
                    700: '#b45309',
                    800: '#92400e',
                    900: '#78350f',
                },
            },
            backgroundImage: {
                'sacco-gradient': 'linear-gradient(135deg, #1e3a5f 0%, #2d4a75 50%, #3d5d8c 100%)',
                'sacco-gradient-light': 'linear-gradient(135deg, #eef2f7 0%, #d5dde9 100%)',
                'card-gradient': 'linear-gradient(135deg, #ffffff 0%, #f8fafc 100%)',
            },
        },
    },

    plugins: [forms],
};
