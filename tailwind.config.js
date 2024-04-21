const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    safelist: [
        'sm:col-start-1',
        'sm:col-start-2',
        'sm:col-start-3',
        'sm:col-start-4',
        'sm:col-start-5',
        'sm:col-start-6',
        'sm:col-start-7',
        'sm:col-start-8',
        'sm:col-start-9',
        'sm:col-start-10',
        'sm:col-start-11',
        'sm:col-start-12',
        'sm:col-start-13',
    ],

    theme: {
        extend: {
            typography: (theme) => ({
                DEFAULT: {
                    css: {
                        ul: {
                            listStyleType: 'square',
                        },
                        'ul > li::marker': {
                            color: theme('colors.red.500'),
                        },
                    },
                },
            }),
            fontFamily: {
                sans: ['Proxima Nova', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                '3xl': '0 35px 60px -15px rgba(0, 0, 0, 0.3)',
            },
        },
    },

    plugins: [
        require('@tailwindcss/forms')({
            strategy: 'class', // only generate classes
        }),
        require('@tailwindcss/aspect-ratio'),
        require('@tailwindcss/typography'),
    ],
};
