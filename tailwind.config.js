import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    future: {
        hoverOnlyWhenSupported: true,
    },

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
                display: ['Poppins', ...defaultTheme.fontFamily.sans],
                serif: ['Instrument Serif', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                paper: 'rgb(var(--paper) / <alpha-value>)',
                surface: 'rgb(var(--surface) / <alpha-value>)',
                ink: {
                    DEFAULT: 'rgb(var(--ink) / <alpha-value>)',
                    muted: 'rgb(var(--ink-muted) / <alpha-value>)',
                },
                line: 'rgb(var(--line) / <alpha-value>)',
                accent: {
                    DEFAULT: 'rgb(var(--accent) / <alpha-value>)',
                    strong: 'rgb(var(--accent-strong) / <alpha-value>)',
                    tint: 'rgb(var(--accent-tint) / <alpha-value>)',
                },
            },
            borderRadius: {
                sm: '0.25rem',
                DEFAULT: '0.5rem',
                md: '0.625rem',
                lg: '0.875rem',
            },
            boxShadow: {
                card: '0 1px 2px 0 rgb(var(--ink) / 0.06), 0 12px 28px -24px rgb(var(--ink) / 0.35)',
                lift: '0 18px 36px -26px rgb(var(--ink) / 0.45)',
                hard: '3px 3px 0 0 rgb(var(--ink) / 1)',
            },
        },
    },

    plugins: [forms],
};
