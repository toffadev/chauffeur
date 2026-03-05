// tailwind.config.js
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                gold: {
                    400: '#D4AF37',
                    500: '#C5A028',
                    600: '#B8941F',
                },
                navy: {
                    800: '#1a1a2e',
                    900: '#16213e',
                    950: '#0f0f23',
                }
            },
            fontFamily: {
                serif: ['Playfair Display', 'serif'],
                sans:  ['Inter', 'sans-serif'],
            }
        }
    }
}