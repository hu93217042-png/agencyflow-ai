/** @type {import('tailwindcss').Config} */
export default {
    content: ['./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php','./storage/framework/views/*.php','./resources/views/**/*.blade.php','./resources/js/**/*.vue'],
    theme: {
        extend: {
            fontFamily: { sans: ['Cairo','Inter','sans-serif'] },
            colors: { brand: { 50:'#eef2ff',100:'#e0e7ff',500:'#6366f1',600:'#4f46e5',700:'#4338ca',900:'#312e81' } },
            borderRadius: { '2xl':'1rem','3xl':'1.5rem' },
        },
    },
    plugins: [require('@tailwindcss/forms')],
};
