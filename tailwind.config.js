/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './**/*.php',
    './blocks/**/*.php',
    './blocks/**/*.js',
    './template-parts/**/*.php',
    './assets/js/**/*.js',
  ],
  theme: {
    extend: {
      fontSize: {
        'h1': '1.625rem',
      },
      colors: {
        primary: '#007cba',
        secondary: '#006ba1',
        dark: '#1a1a1a',
        light: '#f5f5f5',
      },
      fontFamily: {
        sans: ['Lato', 'system-ui', '-apple-system', 'sans-serif'],
        heading: ['Lato', 'sans-serif'],
      },
      spacing: {
        '128': '32rem',
        '144': '36rem',
      },
      maxWidth: {
        'content': '1200px',
        'wide': '1400px',
      },
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
  ],
  // Important for WordPress admin compatibility
  important: true,
  corePlugins: {
    // Disable preflight to avoid conflicts with WordPress admin
    preflight: false,
  },
}