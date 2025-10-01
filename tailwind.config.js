/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./app/Livewire/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        primary: '#0D47A1',
        secondary: '#FFC107',
        success: '#4CAF50',
        warning: '#FF9800',
        danger: '#F44336',
        'chat-user': '#E3F2FD',
        'chat-bot': '#F5F5F5',
        'chat-ai': '#FFF9C4',
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
}
