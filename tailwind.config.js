import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './vendor/wire-elements/modal/src/ModalComponent.php',
    ],

    theme: {
        extend: {
            fontSize: {
                'base': '0.75rem', // This sets the default font size to small (14px)
            },
            fontFamily: {
                sans: defaultTheme.fontFamily.sans,
            },
            // height: {
            //     post_image_xl: "calc((((100vw * 2)/3) * 9)/32)",
            //     post_image_lg: "calc((((100vw * 4)/5) * 9)/32)",
            //     post_image: "calc((100vw * 9)/32)",
            //     admin_master: "94vh",
            // },
        },
    },

    plugins: [forms, typography],
};
