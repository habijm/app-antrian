import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
         "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
      darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                // Pastikan font Plus Jakarta Sans diimport dari Google Fonts dengan semua varian!
                // Contoh import di <head> layout utama:
                // <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
                sans: ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans]
            },
        },
    },

    plugins: [forms, typography],
};
