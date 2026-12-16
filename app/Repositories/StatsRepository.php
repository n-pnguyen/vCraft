<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class StatsRepository
{
    public function incrementView(int $id): void
    {
        // GT 7.3.4: tăng nguyên tử bằng câu lệnh có tham số.
        $pdo = DB::connection()->getPdo();
        $pdo->prepare('UPDATE products SET view_count = view_count + 1 WHERE id = ?')->execute([$id]);
    }

    // ---------- S3-3 (C06): 4 truy vấn thống kê cho dashboard Admin ----------
    // GT 7.3.5–7.3.6: PDO prepare + execute([...]) + fetch, không dùng Eloquent trong lớp này.

    // Đăng nhập sai trong 24h vượt ngưỡng này thì dashboard hiện cảnh báo đỏ (GT 8.2.3)
    public const FAILED_LOGIN_ALERT = 20;

    private const USER_STATUSES = ['pending', 'active', 'locked', 'rejected'];

    private const QUOTE_STATUSES = ['draft', 'sent', 'bidding', 'accepted', 'in_production', 'delivered', 'cancelled'];

    /**
     * Số hộ theo trạng thái tài khoản chủ hộ (D28: workshops không có cột trạng thái).
     * INNER JOIN users + role = artisan, khớp cách hiểu "hộ active" của D12.
     *
     * @return array<string, int> đủ 4 trạng thái, chưa có thì 0
     */
    public function workshopsByStatus(): array
    {
        $stmt = DB::connection()->getPdo()->prepare(
            'SELECT u.status, COUNT(*) AS total
             FROM workshops w
             INNER JOIN users u ON u.id = w.user_id
             WHERE u.role = ?
             GROUP BY u.status'
        );
        $stmt->execute(['artisan']);

        return $this->fillStatuses(self::USER_STATUSES, $stmt);
    }

    /** @return array<string, int> đủ 7 trạng thái yêu cầu báo giá, chưa có thì 0 */
    public function quotesByStatus(): array
    {
        $stmt = DB::connection()->getPdo()->prepare(
            'SELECT status, COUNT(*) AS total FROM quote_requests GROUP BY status'
        );
        $stmt->execute([]);

        return $this->fillStatuses(self::QUOTE_STATUSES, $stmt);
    }

    /**
     * Số sản phẩm theo danh mục (mọi sản phẩm trong CSDL, để đối chiếu phpMyAdmin).
     * LEFT JOIN để danh mục chưa có sản phẩm vẫn hiện 0.
     *
     * @return list<array{name: string, slug: string, total: int}>
     */
    public function productsByCategory(): array
    {
        $stmt = DB::connection()->getPdo()->prepare(
            'SELECT c.name, c.slug, COUNT(p.id) AS total
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id
             GROUP BY c.id, c.name, c.slug, c.sort_order
             ORDER BY c.sort_order, c.id'
        );
        $stmt->execute([]);

        $rows = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $rows[] = ['name' => $row['name'], 'slug' => $row['slug'], 'total' => (int) $row['total']];
        }

        return $rows;
    }

    /**
     * Số lần đăng nhập sai trong 24 giờ qua.
     * Mốc thời gian tính bằng PHP (múi giờ app Asia/Ho_Chi_Minh, cùng múi giờ lúc ghi created_at),
     * không dùng NOW() của MySQL.
     */
    public function failedLoginsLast24h(): int
    {
        $stmt = DB::connection()->getPdo()->prepare(
            'SELECT COUNT(*) AS total FROM activity_logs WHERE action = ? AND created_at >= ?'
        );
        $stmt->execute(['login_failed', now()->subDay()->format('Y-m-d H:i:s')]);

        return (int) $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
    }

    /** Gán số đếm vào danh sách trạng thái cố định, trạng thái chưa có thì 0 */
    private function fillStatuses(array $statuses, \PDOStatement $stmt): array
    {
        $counts = array_fill_keys($statuses, 0);
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $counts[$row['status']] = (int) $row['total'];
        }

        return $counts;
    }
}
