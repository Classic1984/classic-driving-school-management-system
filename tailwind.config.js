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
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // CDSMS corporate brand palette: Navy Blue (#0B1B3D),
                // Classic Gold (#D6A12A), White and Light Grey (#F3F5F8),
                // kept consistent across every module. The intermediate
                // shades below are derived tints/shades of those two
                // anchors, used for hover states, contrast text and
                // tinted surfaces - not separate brand colors of their own.
                paper: '#F3F5F8',
                line: '#E7EAF0',
                navy: {
                    50: '#EAF0FC',
                    100: '#CDDDF6',
                    200: '#9CBBEC',
                    300: '#6694DC',
                    400: '#3D6CC4',
                    500: '#2348A0',
                    600: '#1A3578',
                    700: '#102352',
                    800: '#0B1B3D',
                    900: '#060F2E',
                    DEFAULT: '#0B1B3D',
                },
                gold: {
                    50: '#FDF6E8',
                    100: '#FAEAC7',
                    200: '#F3D488',
                    300: '#E9BB52',
                    400: '#DFA52E',
                    500: '#D6A12A',
                    600: '#A3720A',
                    700: '#7D5908',
                    800: '#5C4206',
                    900: '#3B2A04',
                },
            },
        },
    },

    plugins: [forms],
};
