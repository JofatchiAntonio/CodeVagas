import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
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
                sm: '0.125rem',
                DEFAULT: '0.25rem',
                md: '0.375rem',
                lg: '0.5rem',
            },
            boxShadow: {
                card: '0 1px 0 0 rgb(var(--line) / 0.55), 0 10px 24px -22px rgb(var(--ink) / 0.55)',
                lift: '0 22px 40px -28px rgb(var(--ink) / 0.55)',
                hard: '3px 3px 0 0 rgb(var(--ink) / 1)',
            },
        },
    },

    plugins: [forms],
};
