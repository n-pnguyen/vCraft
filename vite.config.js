import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';
import { existsSync, readdirSync } from 'node:fs';
import { join } from 'node:path';

// D19: 5 entry chung cố định, dùng trên nhiều trang
const sharedEntries = [
  'resources/css/app.css',        // trang công khai + nghệ nhân + người mua
  'resources/js/app.js',
  'resources/css/admin.css',      // khu Admin (Bootstrap + jQuery)
  'resources/js/admin.js',
  'resources/js/mascot/main.jsx', // đảo React linh thú
];

// D19: quét MỘT cấp, tệp nằm trực tiếp trong thư mục mới thành entry.
// Thư mục con (vd. resources/js/pages/lot-form/) chứa module được import,
// tên thư mục bị loại vì không kết thúc bằng đuôi cần tìm.
function scanEntries(dir, ext) {
  if (!existsSync(dir)) return [];
  return readdirSync(dir)
    .filter((name) => name.endsWith(ext))
    .sort()
    .map((name) => join(dir, name).replaceAll('\\', '/'));
}

// Không sửa tệp này khi thêm trang: đặt tệp mới vào đúng thư mục là đủ.
// Thêm tệp khi đang chạy `npm run dev` thì tắt và chạy lại.
const pageEntries = [
  ...scanEntries('resources/css/pages', '.css'), // CSS riêng từng trang
  ...scanEntries('resources/js/pages', '.js'),   // JS riêng từng trang
  ...scanEntries('resources/js/admin', '.js'),   // JS riêng từng trang Admin
];

export default defineConfig({
  plugins: [
    laravel({
      input: [...sharedEntries, ...pageEntries],
      refresh: true,
    }),
    react(),
  ],
});
