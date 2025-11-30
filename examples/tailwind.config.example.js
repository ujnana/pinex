/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
    // Add Pinex package views
    './vendor/ujnana/pinex/src/Views/**/*.blade.php',
  ],
  theme: {
    extend: {
      // You can extend the theme here if needed
    },
  },
  plugins: [],
}
