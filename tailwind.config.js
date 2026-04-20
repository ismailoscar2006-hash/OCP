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
                sans: ['Outfit', 'Figtree', ...defaultTheme.fontFamily.sans],
                display: ['Syne', 'Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                air: {
                    midnight: '#070b14',
                    deep: '#0c1224',
                    panel: '#111827',
                    accent: '#14b8a6',
                    glow: '#2dd4bf',
                    violet: '#8b5cf6',
                    danger: '#f43f5e',
                    warn: '#fbbf24',
                },
            },
            boxShadow: {
                air: '0 25px 80px -20px rgba(20, 184, 166, 0.25), 0 0 0 1px rgba(255,255,255,0.06)',
                'air-inner': 'inset 0 1px 0 rgba(255,255,255,0.08)',
            },
        },
    },

    plugins: [forms],
};
