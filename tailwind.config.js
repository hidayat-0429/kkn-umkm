/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      // Standardisasi border radius (3 levels only)
      borderRadius: {
        'sm': '8px',    // untuk button kecil, badge
        'md': '12px',   // untuk input, card content
        'lg': '16px',   // untuk card
        'xl': '20px',   // untuk large card
        '2xl': '24px',  // untuk section card
        '3xl': '32px',  // untuk hero, large sections
      },
      // Standardisasi spacing (konsisten dengan 4px base)
      spacing: {
        'xs': '4px',    // .25rem
        'sm': '8px',    // .5rem
        'md': '12px',   // .75rem
        'lg': '16px',   // 1rem
        'xl': '20px',   // 1.25rem
        '2xl': '24px',  // 1.5rem
        '3xl': '32px',  // 2rem
        '4xl': '40px',  // 2.5rem
        '5xl': '48px',  // 3rem
      },
      // Custom colors untuk brand consistency
      colors: {
        'brand': {
          'primary': '#10b981',    // emerald-600
          'primary-dark': '#059669', // emerald-700
          'primary-light': '#ecfdf5', // emerald-50
          'secondary': '#14b8a6', // teal-600
          'secondary-light': '#f0fdfa', // teal-50
        },
      },
      // Shadow consistency
      boxShadow: {
        'brand': '0 4px 6px -1px rgba(16, 185, 129, 0.1), 0 2px 4px -1px rgba(16, 185, 129, 0.06)',
        'brand-lg': '0 20px 25px -5px rgba(16, 185, 129, 0.1), 0 10px 10px -5px rgba(16, 185, 129, 0.04)',
      },
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
    require('@tailwindcss/forms'),
  ],
}