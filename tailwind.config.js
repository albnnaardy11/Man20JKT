export default {
    content: ['./resources/**/*.blade.php', './resources/**/*.js', './resources/**/*.vue'],
    theme: {
        extend: {
            colors: {
                primary: { 50: '#f2f7f3', 100: '#e2eee5', 200: '#c5ddcb', 300: '#9fc5aa', 400: '#72a584', 500: '#518765', 600: '#3d6d50', 700: '#315B45', 800: '#284838', 900: '#203a2e' },
                accent: { 50: '#fff9e8', 100: '#fff0c2', 200: '#ffe18a', 300: '#ffcf52', 400: '#FFB823', 500: '#f49b0b', 600: '#d77506', 700: '#b35209', 800: '#923f0f', 900: '#783510' },
            },
            fontFamily: { sans: ['Plus Jakarta Sans Variable', 'Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
            borderRadius: { card: '1rem' },
        },
    },
    plugins: [],
};
