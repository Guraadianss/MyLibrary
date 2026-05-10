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
        'background': '#FFFBF2', // Creamy Ivory
        'primary': '#BC6C25',    // Tiger's Eye - Wood Brown
        'secondary': '#D4A373',  // Buff - Sand
        'accent': '#FEFAE0',     // Cornsilk
        'text': '#283618',       // Artichoke - Dark Greenish Brown
      },
      fontFamily: {
        sans: ['Inter', 'Sora', 'sans-serif'],
      },
    },
  },
  plugins: [],
};
