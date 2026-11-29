/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/views/**/*.php',
        './public/assets/js/app.js',
    ],
    theme: {
        extend: {
            colors: {
                navy: {
                    50: '#f2f6fb',
                    100: '#e2ebf5',
                    200: '#c7d8ea',
                    300: '#9ab9d7',
                    400: '#6592bf',
                    500: '#4273a6',
                    600: '#305b8b',
                    700: '#284a71',
                    800: '#243f5f',
                    900: '#0f2744',
                    950: '#081a2f',
                },
                accent: {
                    50: '#eff5ff',
                    100: '#dbe8fe',
                    500: '#3b82f6',
                    600: '#1d4ed8',
                    700: '#1e40af',
                },
                paper: '#f7f6f3',
                ink: '#18202f',
            },
            fontFamily: {
                sans: ['Inter Variable', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                serif: ['Newsreader Variable', 'Newsreader', 'Georgia', 'Cambria', 'serif'],
            },
            boxShadow: {
                card: '0 1px 2px rgba(15, 39, 68, 0.04), 0 8px 24px -16px rgba(15, 39, 68, 0.18)',
                lift: '0 2px 4px rgba(15, 39, 68, 0.05), 0 18px 40px -24px rgba(15, 39, 68, 0.35)',
            },
            maxWidth: {
                '8xl': '88rem',
            },
            letterSpacing: {
                tightest: '-0.035em',
            },
        },
    },
    plugins: [],
};
