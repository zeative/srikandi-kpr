/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                custom: "#E04E24",
            },
        },
    },
    daisyui: {
        themes: ["wireframe"],
    },
    plugins: [require("daisyui"), require('@tailwindcss/typography'),],
};
