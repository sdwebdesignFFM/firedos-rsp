const defaultTheme = require('tailwindcss/defaultTheme');
const animate = require('tailwindcss-animate');

/** @type {import('tailwindcss').Config} */
module.exports = {
    darkMode: ['class'],
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './pages/**/*.{ts,tsx,vue}',
        './components/**/*.{ts,tsx,vue}',
        './app/**/*.{ts,tsx,vue}',
        './resources/js/**/*.{ts,tsx,vue}',
    ],
    prefix: '',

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
        container: {
            center: true,
            padding: '2rem',
            screens: {
                '2xl': '1400px',
            },
        },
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
            keyframes: {
                'accordion-down': {
                    from: { height: 0 },
                    to: { height: 'var(--radix-accordion-content-height)' },
                },
                'accordion-up': {
                    from: { height: 'var(--radix-accordion-content-height)' },
                    to: { height: 0 },
                },
            },
            animation: {
                'accordion-down': 'accordion-down 0.2s ease-out',
                'accordion-up': 'accordion-up 0.2s ease-out',
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms')({
            strategy: 'class', // only generate classes
        }),
        require('@tailwindcss/aspect-ratio'),
        require('@tailwindcss/typography'),
        animate,
    ],
};
