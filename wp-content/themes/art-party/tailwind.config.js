/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './template-parts/**/*.php',
    './inc/**/*.php',
    './js/**/*.js',
    './src/**/*.css',
  ],
  theme: {
    extend: {
      colors: {
        pink: '#ea5283',
        'pink-dark': '#d63d6e',
        'pink-light': '#fdf2f6',
        teal: '#4ecdc4',
        'teal-dark': '#3bb5ad',
        'teal-light': '#f0faf9',
        gold: '#f7b731',
        'gold-dark': '#e5a320',
        'gold-light': '#fef9ed',
        dark: '#333333',
        body: '#495565',
        muted: '#697282',
        'light-gray': '#99a1ae',
        'bg-light': '#f8fafb',
        'bg-gray': '#f2f4f6',
        'overlay-pink': '#d9739f',
        navy: '#101727',
        cream: '#fffbf0',
        'warm-white': '#fefdfb',
        'soft-gray': '#f6f5f3',
      },

      fontFamily: {
        display: ['"Chewy"', 'cursive'],
        body: ['"Lato"', 'sans-serif'],
      },

      maxWidth: {
        'content': '800px',
        'wide': '1200px',
      },
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
  ],
}
