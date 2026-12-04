import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/css/app.css', 'resources/css/pages/workspace.css', 'resources/css/pages/home.css', 'resources/css/pages/workshops.css', 'resources/js/app.js', 'resources/js/map.js',
        'resources/css/pages/auth.css', 'resources/js/pages/artisan-register.js',
        'resources/css/admin.css', 'resources/js/admin.js',
        'resources/js/mascot/main.jsx',
      ],
      refresh: true,
    }),
    react(),
  ],
});
