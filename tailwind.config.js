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
            screens: {
                'nav': '1220px', // Breakpoint personnalisé pour le menu navigation
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#211951',
                    50: '#f5f3ff',
                    100: '#ede9fe',
                    200: '#ddd6fe',
                    300: '#c4b5fd',
                    400: '#a78bfa',
                    500: '#211951',
                    600: '#1a1440',
                    700: '#140f30',
                    800: '#0d0a20',
                    900: '#070510',
                },
                secondary: {
                    DEFAULT: '#836FFF',
                    50: '#f5f3ff',
                    100: '#ede9fe',
                    200: '#ddd6fe',
                    300: '#c4b5fd',
                    400: '#a78bfa',
                    500: '#836FFF',
                    600: '#6956cc',
                    700: '#523e99',
                    800: '#3a2b66',
                    900: '#231933',
                },
                accent: {
                    DEFAULT: '#15F5BA',
                    50: '#e6fef9',
                    100: '#ccfdf3',
                    200: '#99fbe7',
                    300: '#66f9db',
                    400: '#33f7cf',
                    500: '#15F5BA',
                    600: '#11c495',
                    700: '#0d9370',
                    800: '#09624a',
                    900: '#053125',
                },
                light: {
                    DEFAULT: '#F0F3FF',
                },
            },
        },
    },

    plugins: [forms],
};
