import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/css/app.css', 'resources/css/pages/workspace.css', 'resources/js/app.js',       // trang công khai + nghệ nhân + người mua
        'resources/css/pages/auth.css', 'resources/js/pages/artisan-register.js',             // đăng nhập / đăng ký (S1-1)
        'resources/css/pages/workshop-profile.css', 'resources/js/pages/workshop-profile.js',
        'resources/css/pages/artisan-products.css',
        'resources/js/pages/artisan-products.js',
        'resources/css/pages/home.css',                       // trang chủ + bản đồ (S1-3)
        'resources/js/map.js',                                // trang chủ + bản đồ (S1-3)
        'resources/css/admin.css', 'resources/js/admin.js',   // khu Admin (Bootstrap + jQuery)
        'resources/js/admin/approvals.js',                    // trang duyệt hộ (S1-2)
        'resources/js/admin/users.js',                        // trang người dùng: khóa/mở, tạo hộ (S1-2)
        'resources/js/mascot/main.jsx',                       // đảo React linh thú
      ],
      refresh: true,
    }),
    react(),
  ],
});
