<?php

namespace Database\Seeders;

use App\Models\LotMilestone;
use App\Models\MaterialBatch;
use App\Models\ProductionLot;
use App\Models\Workshop;
use App\Services\ImageProcessor;
use App\Services\ProductionLotService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

// 4 lô thật của 2 hộ chính theo docs/08 mục 2.6, 2.7, 3.6, 3.7 (A05, A06, T01, T02)
// Ảnh mốc đọc từ manifest.json (owner = lot_milestone, key = "<mã lô>#<sort_order>") qua ImageService (D21, T08)
// Công khai bằng ProductionLotService::publish() để kiểm tra đủ điều kiện C04
// Mã và qr_token cố định để in sẵn nhãn QR (docs/08 mục 2.6); lô factory đánh số từ 0005
class LotSeeder extends Seeder
{
    // Thư mục ảnh nguồn; test có thể đổi sang thư mục tạm
    public string $sourceDir;

    // GT 6.2.6: mảng lô nguyên liệu theo docs/08 mục 2.7, 3.7
    private const MATERIALS = [
        [
            'workshop' => 'lo-gom-co-ba-xoan',
            'code' => 'NL-2026-0001',
            'material_type' => 'dat_set',
            'source_location' => 'Nguồn nguyên liệu trong nước, hồ sơ demo',
            'supplier' => 'Hợp tác xã Nguyên liệu Gốm Việt – giả lập',
            'received_on' => '2026-09-28',
            'quantity_note' => '120 kg',
            'description' => 'Đất sét trắng đã lọc dùng cho lô ấm chén.',
            'qr_token' => 'nlbx202609',
        ],
        [
            'workshop' => 'lo-gom-co-ba-xoan',
            'code' => 'NL-2026-0002',
            'material_type' => 'dat_set',
            'source_location' => 'Nguồn nguyên liệu trong nước, hồ sơ demo',
            'supplier' => 'Hợp tác xã Nguyên liệu Gốm Việt – giả lập',
            'received_on' => '2026-10-26',
            'quantity_note' => '150 kg',
            'description' => 'Đất sét trắng và cao lanh phối trộn dùng cho lô bình men lam.',
            'qr_token' => 'nlbx202610',
        ],
        [
            'workshop' => 'xuong-gom-ong-ly',
            'code' => 'NL-2026-0003',
            'material_type' => 'dat_set',
            'source_location' => 'Nguồn trong nước, hồ sơ demo',
            'supplier' => 'Công ty Nguyên liệu Gốm Mới – giả lập',
            'received_on' => '2026-09-25',
            'quantity_note' => '180 kg',
            'description' => 'Đất sét phối liệu dùng cho bộ quà doanh nghiệp.',
            'qr_token' => 'nlol202609',
        ],
        [
            'workshop' => 'xuong-gom-ong-ly',
            'code' => 'NL-2026-0004',
            'material_type' => 'dat_set',
            'source_location' => 'Nguồn trong nước, hồ sơ demo',
            'supplier' => 'Công ty Nguyên liệu Gốm Mới – giả lập',
            'received_on' => '2026-10-27',
            'quantity_note' => '600 kg',
            'description' => 'Đất sét trắng dùng cho lô cốc in logo.',
            'qr_token' => 'nlol202610',
        ],
    ];

    // Mỗi mốc: [stage, title, happened_on, description]; sort_order = vị trí trong mảng + 1
    private const LOTS = [
        [
            'workshop' => 'lo-gom-co-ba-xoan',
            'code' => 'BT-2026-0001',
            'name' => 'Bình men lam tháng 11/2026',
            'story' => 'Lô bình lọ vẽ tay, số lượng nhỏ, tập trung họa tiết sen và cá chép.',
            'quantity' => 5,
            'started_on' => '2026-11-01',
            'finished_on' => '2026-11-14',
            'qr_token' => 'bxml202611',
            'materials' => ['NL-2026-0002'],
            'milestones' => [
                ['chon_dat', 'Chọn và lọc đất', '2026-11-01', 'Loại bỏ sạn, phối trộn đất sét trắng'],
                ['nhao_dat', 'Nhào đất', '2026-11-02', 'Nhào kỹ để đất đồng nhất, giảm bọt khí'],
                ['tao_hinh', 'Tạo hình', '2026-11-04', 'Vuốt và chỉnh dáng từng bình'],
                ['phoi_say', 'Phơi mộc', '2026-11-06', 'Phơi chậm trong khu vực thoáng, tránh nứt'],
                ['ve_hoa_van', 'Vẽ men lam', '2026-11-09', 'Vẽ sen, cá chép và mây bằng bút lông'],
                ['trang_men', 'Tráng men', '2026-11-11', 'Phủ men trong và làm sạch chân đế'],
                ['nung', 'Nung và kiểm tra', '2026-11-14', 'Nung, làm nguội, phân loại thành phẩm'],
            ],
        ],
        [
            'workshop' => 'lo-gom-co-ba-xoan',
            'code' => 'BT-2026-0002',
            'name' => 'Bộ trà Trúc Lam',
            'story' => 'Lô ấm chén gia dụng lấy cảm hứng từ bụi trúc ven làng.',
            'quantity' => 5,
            'started_on' => '2026-10-05',
            'finished_on' => '2026-10-17',
            'qr_token' => 'bxtr202610',
            'materials' => ['NL-2026-0001'],
            'milestones' => [
                ['chon_dat', 'Chuẩn bị đất', '2026-10-05', 'Lọc và ủ đất trước khi tạo hình'],
                ['tao_hinh', 'Tạo ấm và chén', '2026-10-07', 'Tạo từng bộ phận, gắn quai và vòi ấm'],
                ['hoan_thien', 'Sửa mộc', '2026-10-09', 'Tỉa chân, kiểm tra độ cân của nắp'],
                ['ve_hoa_van', 'Vẽ họa tiết', '2026-10-12', 'Vẽ thân trúc và lá trúc bằng màu lam'],
                ['trang_men', 'Tráng men', '2026-10-14', 'Tráng men trắng trong'],
                ['nung', 'Nung và hoàn thiện', '2026-10-17', 'Nung, kiểm tra nắp ấm và đóng bộ'],
            ],
        ],
        [
            'workshop' => 'xuong-gom-ong-ly',
            'code' => 'BT-2026-0003',
            'name' => 'Cốc logo tháng 11/2026',
            'story' => 'Sản xuất thử cốc in logo theo mẫu chuẩn trước khi nhận một phần đơn hàng lớn.',
            'quantity' => 500,
            'started_on' => '2026-11-02',
            'finished_on' => '2026-11-15',
            'qr_token' => 'ollogo2611',
            'materials' => ['NL-2026-0004'],
            'milestones' => [
                ['khac', 'Duyệt mẫu', '2026-11-02', 'Chốt dáng cốc, màu men và vị trí logo'],
                ['chon_dat', 'Chuẩn bị nguyên liệu', '2026-11-03', 'Kiểm tra đất và phối liệu'],
                ['tao_hinh', 'Tạo hình', '2026-11-05', 'Tạo thân cốc và gắn quai'],
                ['nung', 'Nung sơ bộ', '2026-11-08', 'Nung mộc và loại sản phẩm biến dạng'],
                ['ve_hoa_van', 'Trang trí logo', '2026-11-10', 'Căn vị trí logo theo mẫu đã duyệt'],
                ['trang_men', 'Phủ men và nung', '2026-11-12', 'Phủ men, nung hoàn thiện'],
                ['hoan_thien', 'Kiểm tra, đóng gói', '2026-11-15', 'Kiểm tra màu, quai, logo và đóng thùng'],
            ],
        ],
        [
            'workshop' => 'xuong-gom-ong-ly',
            'code' => 'BT-2026-0004',
            'name' => 'Bộ quà doanh nghiệp',
            'story' => 'Hoàn thiện bộ quà có logo theo mẫu đã duyệt, ghép đủ sản phẩm đạt chuẩn trước khi đóng hộp.',
            'quantity' => 5,
            'started_on' => '2026-10-03',
            'finished_on' => '2026-10-16',
            'qr_token' => 'olgift2610',
            'materials' => ['NL-2026-0003'],
            'milestones' => [
                ['khac', 'Duyệt thiết kế', '2026-10-03', 'Chốt bộ hai cốc, khay và hộp'],
                ['tao_hinh', 'Tạo hình', '2026-10-05', 'Tạo từng chi tiết của bộ quà'],
                ['hoan_thien', 'Sửa mộc', '2026-10-08', 'Làm nhẵn, kiểm tra kích thước'],
                ['ve_hoa_van', 'Trang trí', '2026-10-10', 'Thêm logo và thông điệp'],
                ['nung', 'Nung hoàn thiện', '2026-10-13', 'Nung men theo mẻ'],
                ['hoan_thien', 'Ghép bộ, đóng hộp', '2026-10-16', 'Ghép sản phẩm đạt chuẩn vào hộp quà'],
            ],
        ],
    ];

    public function __construct()
    {
        $this->sourceDir = database_path('seeders/images');
    }

    public function run(ImageProcessor $images, ProductionLotService $lots): void
    {
        // Kiểm tra toàn bộ trước khi ghi gì, tránh seed dở dang
        $workshops = $this->workshops();
        $imageRows = $this->milestoneRows();
        $this->validate($imageRows);

        Storage::disk('public')->deleteDirectory('uploads/lot-milestones');

        $materials = [];
        foreach (self::MATERIALS as $data) {
            $workshop = $workshops[$data['workshop']];
            unset($data['workshop']);
            $materials[$data['code']] = MaterialBatch::create([...$data, 'workshop_id' => $workshop->id]);
        }

        foreach (self::LOTS as $data) {
            // Tạo ở trạng thái chưa công khai, chỉ publish() mới được bật (C04)
            $lot = ProductionLot::create([
                'workshop_id' => $workshops[$data['workshop']]->id,
                'code' => $data['code'],
                'name' => $data['name'],
                'story' => $data['story'],
                'quantity' => $data['quantity'],
                'started_on' => $data['started_on'],
                'finished_on' => $data['finished_on'],
                'status' => ProductionLot::STATUS_COMPLETED,
                'is_public' => false,
                'qr_token' => $data['qr_token'],
                'hidden_by_admin' => false,
            ]);

            $lot->materialBatches()->sync(
                collect($data['materials'])->map(fn (string $code) => $materials[$code]->id)->all()
            );

            foreach ($data['milestones'] as $index => [$stage, $title, $date, $description]) {
                $sortOrder = $index + 1;
                $milestone = $lot->milestones()->create([
                    'stage' => $stage,
                    'title' => $title,
                    'happened_on' => $date,
                    'description' => $description,
                    'sort_order' => $sortOrder,
                ]);

                $this->attachImages($images, $milestone, $imageRows->get("{$data['code']}#{$sortOrder}"));
            }

            $lots->publish($lot);
            $this->command?->info("  {$lot->code}: ".count($data['milestones']).' mốc, đã công khai');
        }
    }

    /** @param Collection<int, array<string, mixed>> $rows */
    private function attachImages(ImageProcessor $images, LotMilestone $milestone, Collection $rows): void
    {
        foreach ($rows->sortBy('sort') as $row) {
            $path = $this->sourceDir.DIRECTORY_SEPARATOR.$row['file'];
            $upload = new UploadedFile($path, $row['file'], 'image/jpeg', null, true);

            $image = $images->store($upload, $milestone, 'lot-milestones');
            $image->update(['alt' => $row['alt']]);
        }
    }

    /** @return array<string, Workshop> */
    private function workshops(): array
    {
        $slugs = collect(self::LOTS)->pluck('workshop')->unique();
        $workshops = Workshop::whereIn('slug', $slugs)->get()->keyBy('slug')->all();

        foreach ($slugs as $slug) {
            if (! isset($workshops[$slug]) || $workshops[$slug]->approved_at === null) {
                throw new RuntimeException("Chưa có hộ đã duyệt \"{$slug}\" – chạy WorkshopSeeder trước LotSeeder.");
            }
        }

        return $workshops;
    }

    // Các dòng manifest của mốc, nhóm theo key "<mã lô>#<sort_order>"
    /** @return Collection<string, Collection<int, array<string, mixed>>> */
    private function milestoneRows(): Collection
    {
        $manifestPath = $this->sourceDir.DIRECTORY_SEPARATOR.'manifest.json';

        if (! is_file($manifestPath)) {
            throw new RuntimeException("Không tìm thấy manifest ảnh: {$manifestPath}");
        }

        $data = json_decode((string) file_get_contents($manifestPath), true);

        if (! is_array($data)) {
            throw new RuntimeException('manifest.json không phải JSON hợp lệ: '.json_last_error_msg());
        }

        return collect($data)
            ->filter(fn ($row) => is_array($row) && ($row['owner'] ?? null) === 'lot_milestone')
            ->groupBy(fn (array $row) => (string) ($row['key'] ?? ''));
    }

    /** @param Collection<string, Collection<int, array<string, mixed>>> $rows */
    private function validate(Collection $rows): void
    {
        $expectedKeys = collect(self::LOTS)->flatMap(
            fn (array $lot) => collect($lot['milestones'])->keys()->map(fn (int $i) => $lot['code'].'#'.($i + 1))
        );

        foreach ($rows->flatten(1) as $row) {
            $file = (string) ($row['file'] ?? '');
            $key = (string) ($row['key'] ?? '');

            foreach (['file', 'key', 'sort', 'alt'] as $field) {
                if (! isset($row[$field]) || $row[$field] === '') {
                    throw new RuntimeException("Dòng manifest lot_milestone của tệp \"{$file}\" thiếu trường \"{$field}\".");
                }
            }

            if (basename($file) !== $file || ! is_file($this->sourceDir.DIRECTORY_SEPARATOR.$file)) {
                throw new RuntimeException("Không tìm thấy tệp ảnh \"{$file}\" trong database/seeders/images.");
            }

            if (! $expectedKeys->contains($key)) {
                throw new RuntimeException("Tệp \"{$file}\": không có mốc nào có key \"{$key}\" trong LotSeeder.");
            }
        }

        // C04: mốc nào cũng phải có ảnh, báo rõ mốc thiếu thay vì để publish() báo chung chung
        foreach ($expectedKeys as $key) {
            if (! $rows->has($key)) {
                throw new RuntimeException("Mốc \"{$key}\" chưa có ảnh trong manifest.json (owner = lot_milestone).");
            }
        }
    }
}
