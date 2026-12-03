import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/css/app.css', 'resources/css/pages/workspace.css', 'resources/css/pages/home.css', 'resources/js/app.js', 'resources/js/map.js',       // trang công khai + nghệ nhân + người mua
        'resources/css/admin.css', 'resources/js/admin.js',   // khu Admin (Bootstrap + jQuery)
        'resources/js/mascot/main.jsx',                       // đảo React linh thú
      ],
      refresh: true,
    }),
    react(),
  ],
});
