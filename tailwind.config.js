module.exports = {
    darkMode: 'class',
    content: [
        './app/Filament/**/*.php',
        './resources/views/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                gray: {
                    800: '#1f2937',
                },
            },
        },
    },
    plugins: [
        require('@filament/tailwind-plugin'),
        require('@tailwindcss/forms'),
    ],
}