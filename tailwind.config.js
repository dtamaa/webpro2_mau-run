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
                haas: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#181d26',
                'primary-active': '#0d1218',
                canvas: '#ffffff',
                'surface-soft': '#f8fafc',
                'surface-strong': '#e0e2e6',
                'surface-dark': '#181d26',
                ink: '#181d26',
                body: '#333840',
                muted: '#41454d',
                hairline: '#dddddd',
                link: '#1b61c9',
                on: {
                    primary: '#ffffff',
                    dark: '#ffffff',
                },
                signature: {
                    coral: '#aa2d00',
                    forest: '#0a2e0e',
                    cream: '#f5e9d4',
                    peach: '#fcab79',
                    mint: '#a8d8c4',
                    yellow: '#f4d35e',
                    mustard: '#d9a441',
                },
                'info-border': '#458fff',
            },
            fontSize: {
                'display-lg': ['40px', { lineHeight: '1.2', fontWeight: '400' }],
                'display-md': ['32px', { lineHeight: '1.2', fontWeight: '400' }],
                'title-lg': ['24px', { lineHeight: '1.35', fontWeight: '400', letterSpacing: '0.12px' }],
                'title-sm': ['18px', { lineHeight: '1.4', fontWeight: '500' }],
                'title-md': ['20px', { lineHeight: '1.5', fontWeight: '400' }],
                'label-md': ['16px', { lineHeight: '1.4', fontWeight: '500' }],
                'button': ['16px', { lineHeight: '1.4', fontWeight: '500' }],
                'body-md': ['14px', { lineHeight: '1.25', fontWeight: '400' }],
                'caption': ['14px', { lineHeight: '1.35', fontWeight: '500', letterSpacing: '0.16px' }],
            },
            spacing: {
                'section': '96px',
            },
            borderRadius: {
                'lg': '12px',
                'md': '10px',
                'sm': '6px',
            },
        },
    },

    plugins: [forms],
};
