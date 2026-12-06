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
            colors: {
                primary: '#A99ADD',
                'primary-soft': '#E9E1F7',
                lavender: '#DCD2F5',
                mint: '#D3EBDD',
                peach: '#F8DCCF',
                butter: '#F8EABF',
                income: '#639575',
                expense: '#C77970',
                savings: '#8F7ABD',
                canvas: '#FFFDF9',
                surface: '#FFFFFF',
                'surface-muted': '#F8F6FB',
                line: '#EEEAF2',
                ink: '#484451',
                'ink-muted': '#898392',
                disabled: '#C9C5CE',
            },
            fontFamily: {
                sans: ['Nunito Sans', ...defaultTheme.fontFamily.sans],
                display: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                soft: '0 18px 50px -32px rgba(72, 68, 81, 0.35)',
            },
        },
    },

    plugins: [forms],
};
