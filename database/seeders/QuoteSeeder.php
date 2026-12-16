<?php

namespace Database\Seeders;

use App\Models\Bid;
use App\Models\Category;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Models\Workshop;
use App\Services\BidDecisionService;
use App\Services\BidService;
use App\Services\QuoteRequestService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

// 4 yêu cầu báo giá demo (docs/03 mục 7.6): delivered, in_production, bidding (3 chào giá), draft
// Không gán status trực tiếp: đi qua đúng các service của luồng thật → mọi bước qua
// QuoteStateMachine::transition(), có quote_status_logs + activity_logs (T03, T04, D13, D24)
class QuoteSeeder extends Seeder
{
    private const BUYER_EMAIL = 'buyer@vcraft.test';
    private const ADDRESS = '144 Xuân Thủy, Cầu Giấy, Hà Nội';
    private const PHONE = '0912345678';

    // Mốc "bây giờ" thật; các bước chạy lùi ngày so với mốc này
    private Carbon $base;

    public function __construct(
        private QuoteRequestService $quotes,
        private BidService $bids,
        private BidDecisionService $decisions,
    ) {}

    public function run(): void
    {
        $this->base = now()->startOfMinute();
        $buyer = User::where('email', self::BUYER_EMAIL)->firstOrFail();

        try {
            // Tạo theo thứ tự thời gian để mã YC- tăng dần
            $this->seedDelivered($buyer);
            $this->seedInProduction($buyer);
            $this->seedBidding($buyer);
            $this->seedDraft($buyer);
        } finally {
            // Trả lại giờ thật và bỏ người dùng giả lập
            Carbon::setTestNow();
            Auth::forgetUser();
        }
    }

    // YC 1 – đặt thẳng Bà Xoan (B04), đã giao: người mua xem được QR lô gắn với đơn
    private function seedDelivered(User $buyer): void
    {
        $baXoan = $this->workshop('lo-gom-co-ba-xoan');

        $quote = $this->as(-40, '09:00', $buyer, fn () => $this->quotes->createDraft($buyer, $this->fields('binh-lo', [
            'title' => '200 bình men lam làm quà tặng hội nghị',
            'description' => "Bình men lam vẽ tay họa tiết sen, cao khoảng 25 cm, có hộp giấy.\nẢnh mẫu: bình men lam trong lô BT-2026-0001 trên trang của hộ.",
            'quantity' => 200,
            'unit' => 'chiếc',
            'budget_per_unit' => 450000,
            'needed_by' => $this->day(-7),
            'bidding_deadline' => $this->at(-37, '17:00'),
        ]), $baXoan));

        $this->as(-40, '09:10', $buyer, fn () => $this->quotes->send($quote, $buyer));
        $bid = $this->bid(-39, '14:00', $quote, $baXoan, 420000, 200, -12,
            'Lò gia đình bốn đời, mỗi bình vẽ tay một nét riêng. Tặng kèm hộp giấy in tên đơn vị.');
        $this->as(-36, '10:00', $buyer, fn () => $this->decisions->accept($quote, $buyer, [
            ['bid_id' => $bid->id, 'allocated_quantity' => 200],
        ]));
        $this->confirm(-35, '08:30', $bid, $baXoan);
        $this->as(-8, '16:00', $buyer, fn () => $this->decisions->markDelivered($quote, $buyer));
    }

    // YC 2 – yêu cầu chung (B03), 3 hộ chào giá, chốt Ông Lý, đang sản xuất
    private function seedInProduction(User $buyer): void
    {
        $ongLy = $this->workshop('xuong-gom-ong-ly');

        $quote = $this->as(-20, '08:00', $buyer, fn () => $this->quotes->createDraft($buyer, $this->fields('qua-tang-in-logo', [
            'title' => '5.000 cốc in logo Trường ĐH Công nghệ',
            'description' => "Cốc sứ trắng 300 ml, in logo hai màu xanh – trắng, men bóng, đóng hộp từng chiếc.\nLogo gửi bản vector sau khi chốt.",
            'quantity' => 5000,
            'unit' => 'chiếc',
            'budget_per_unit' => 20000,
            'needed_by' => $this->day(20),
            'bidding_deadline' => $this->at(-14, '17:00'),
        ])));

        $this->as(-20, '08:15', $buyer, fn () => $this->quotes->send($quote, $buyer));
        $chosen = $this->bid(-19, '10:00', $quote, $ongLy, 18000, 5000, 15,
            'Xưởng chuyên quà tặng in logo, nhận đủ 5.000 chiếc, giao sớm 5 ngày, miễn phí in thử 10 mẫu.');
        $this->bid(-18, '15:30', $quote, $this->workshop('gom-lam-viet'), 16500, 2500, 18,
            'Nhận làm một nửa số lượng với giá tốt.');
        $this->bid(-17, '09:45', $quote, $this->workshop('nha-gom-binh-minh'), 19500, 5000, 25,
            'Men bóng cao cấp, bảo hành vỡ khi vận chuyển.');

        $this->as(-13, '11:00', $buyer, fn () => $this->decisions->accept($quote, $buyer, [
            ['bid_id' => $chosen->id, 'allocated_quantity' => 5000],
        ]));
        // Hộ duy nhất được chọn xác nhận → hệ thống chuyển accepted → in_production
        $this->confirm(-12, '08:00', $chosen, $ongLy);
    }

    // YC 3 – yêu cầu chung đang nhận chào giá, 3 chào giá để demo so sánh + chốt nhiều hộ (B05, G06)
    private function seedBidding(User $buyer): void
    {
        $quote = $this->as(-6, '09:00', $buyer, fn () => $this->quotes->createDraft($buyer, $this->fields('am-chen', [
            'title' => '1.000 bộ ấm chén quà Tết cho doanh nghiệp',
            'description' => "Bộ ấm chén 6 chén + 1 ấm, men rạn hoặc men lam, có hộp gỗ.\nCần mẫu thử trước khi sản xuất hàng loạt.",
            'quantity' => 1000,
            'unit' => 'bộ',
            'budget_per_unit' => 300000,
            'needed_by' => $this->day(45),
            'bidding_deadline' => $this->at(14, '17:00'),
        ])));

        $this->as(-6, '09:20', $buyer, fn () => $this->quotes->send($quote, $buyer));
        // Nhận một phần (G06)
        $this->bid(-5, '14:00', $quote, $this->workshop('lo-gom-co-ba-xoan'), 320000, 400, 40,
            'Men lam vẽ tay, nhận 400 bộ để giữ chất lượng thủ công.');
        $this->bid(-4, '10:30', $quote, $this->workshop('xuong-gom-ong-ly'), 280000, 1000, 38,
            'Nhận đủ 1.000 bộ, tặng in tên doanh nghiệp lên hộp gỗ.');
        // Giao sau needed_by → cột "kịp hạn" báo trễ
        $this->bid(-3, '16:15', $quote, $this->workshop('nha-gom-binh-minh'), 250000, 600, 50,
            'Giá tốt nhất, giao sau Tết vài ngày.');
    }

    // YC 4 – nháp, chưa gửi: demo sửa/xóa (T04)
    private function seedDraft(User $buyer): void
    {
        $this->as(-1, '20:00', $buyer, fn () => $this->quotes->createDraft($buyer, $this->fields('bat-dia', [
            'title' => '300 bộ bát đĩa cho nhà hàng',
            'description' => 'Bát cơm, bát canh, đĩa 20 cm; men trắng ngà, chịu được máy rửa bát.',
            'quantity' => 300,
            'unit' => 'bộ',
            'budget_per_unit' => 150000,
            'needed_by' => $this->day(60),
            'bidding_deadline' => $this->at(20, '17:00'),
        ])));
    }

    // Hộ mở yêu cầu (seen_at) rồi gửi chào giá; chào giá đầu tiên → hệ thống chuyển sent → bidding
    private function bid(int $days, string $time, QuoteRequest $quote, Workshop $workshop,
        int $unitPrice, int $quantity, int $deliveryDays, string $note): Bid
    {
        return $this->as($days, $time, $workshop->user, function () use ($quote, $workshop, $unitPrice, $quantity, $deliveryDays, $note) {
            $this->bids->markSeen($quote, $workshop);

            return $this->bids->submit($quote, $workshop, [
                'unit_price' => $unitPrice,
                'quantity_offered' => $quantity,
                'delivery_date' => $this->day($deliveryDays),
                'note' => $note,
            ]);
        });
    }

    // Hộ được chọn "Nhận đơn, bắt đầu sản xuất" với lô đầu tiên (theo mã) không bị Admin ẩn
    private function confirm(int $days, string $time, Bid $bid, Workshop $workshop): void
    {
        $lotId = $workshop->productionLots()->where('hidden_by_admin', false)->orderBy('code')->value('id')
            ?? throw new RuntimeException("Hộ {$workshop->slug} chưa có lô sản xuất – chạy LotSeeder trước QuoteSeeder.");

        $this->as($days, $time, $workshop->user, fn () => $this->decisions->confirm($bid, $workshop, $lotId));
    }

    // Chạy $work ở thời điểm lùi/tiến so với $base, với người gửi request là $actor (activity_logs.user_id – D24)
    private function as(int $days, string $time, User $actor, callable $work): mixed
    {
        Carbon::setTestNow($this->at($days, $time));
        Auth::setUser($actor);

        return $work();
    }

    private function fields(string $categorySlug, array $data): array
    {
        return $data + [
            'category_id' => Category::where('slug', $categorySlug)->value('id')
                ?? throw new RuntimeException("Thiếu danh mục {$categorySlug} – chạy CategorySeeder trước."),
            'delivery_address' => self::ADDRESS,
            'contact_phone' => self::PHONE,
        ];
    }

    private function workshop(string $slug): Workshop
    {
        return Workshop::with('user')->where('slug', $slug)->firstOrFail();
    }

    private function at(int $days, string $time): Carbon
    {
        [$hour, $minute] = explode(':', $time);

        return $this->base->copy()->addDays($days)->setTime((int) $hour, (int) $minute);
    }

    private function day(int $days): string
    {
        return $this->base->copy()->addDays($days)->toDateString();
    }
}
