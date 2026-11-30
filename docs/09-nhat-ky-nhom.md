# 09 – Nhật ký nhóm

## Nhật ký tự động (Claude)

### 30/11/2026 – Sprint 0
- Đã làm:
  - S0-1 (TV1, n-pnguyen): khởi tạo Laravel 12 (1c56c74), bỏ Tailwind + tách route 6 tệp (8ff3fc3), gỡ concurrently (64f23fe), migration 19 bảng nghiệp vụ + 16 model (943388c), đưa AGENTS.md/CLAUDE.md về gốc (d962442, a7c3a76); merge vào main ở debb16b (merge cục bộ, không qua PR).
  - Docs (TV1): docs/03-co-so-du-lieu.md (9100f63), docs/02-kien-truc.md (b71467d), docs/09 (6ea40df); nội dung docs/09 bị xóa ở c4f14b6 (bản đầy đủ ở 0100ade).
- Đang làm:
  - S0-3 (TV2, Tda2611): nhánh `thu`, PR #1 – docs/06-giao-dien.md + 9 wireframe (a0885dd, d309157), chờ duyệt.
  - S0-4 (TV3, thuir184): nhánh `thuy`, PR #2 – docs/01-yeu-cau.md, 07-kiem-thu.md, 08-noi-dung-mau.md (a5d038f, e239551, 9489050), chờ duyệt.
- Trễ so với lịch: không (hạn Sprint 0 là 02/12). Chưa bắt đầu: S0-2 (seeder), phần code S0-3 (base.css, layouts/public, trang lỗi), docs/04, docs/05.
- Quyết định/thay đổi thiết kế phát hiện được: D01–D08 (ghim PHP 8.2 trong composer.json, plugin-react ^5, tách route 6 tệp, bỏ axios dùng fetch, bỏ composer dev/concurrently, thay welcome.blade.php) ghi ở 0100ade, đã bị xóa khỏi tệp này ở c4f14b6; docs/06 (PR #1) đề xuất thêm mục menu "Khám phá cùng linh thú" `/kham-pha` bên cạnh widget nổi.
- Việc ngày mai: TV1 duyệt + merge PR #1, #2; S0-2 trên `feature/S0-2-seeders`; docs/04 + docs/05 trên `docs/S0-1-luong-nghiep-vu-route`. TV2 S0-3 base.css + layout trên `feature/S0-3-layout-base-css` (sau khi PR #1 merge). TV3 ảnh + nội dung 2 hộ trên `docs/S0-4-anh-noi-dung-2-ho` (sau khi PR #2 merge).
