<?php

namespace Tests\Feature;

use App\Models\ProductionLot;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArtisanQrPrintTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_sees_qr_on_lot_page_and_twelve_print_labels(): void
    {
        [$user, $lot] = $this->artisanLot('mot');

        $this->actingAs($user)->get(route('artisan.lots.edit', $lot))
            ->assertOk()
            ->assertSee(route('artisan.lots.print', $lot), false)
            ->assertSee('data:image/svg+xml;base64,', false);

        $response = $this->actingAs($user)->get(route('artisan.lots.print', $lot));

        $response->assertOk()
            ->assertSee($lot->code)
            ->assertSee($lot->workshop->name)
            ->assertSee('data-print-labels', false);
        $this->assertSame(12, substr_count($response->getContent(), 'class="qr-label"'));
    }

    public function test_artisan_cannot_print_another_workshops_lot(): void
    {
        [$firstUser] = $this->artisanLot('mot');
        [, $secondLot] = $this->artisanLot('hai');

        $this->actingAs($firstUser)
            ->get(route('artisan.lots.print', $secondLot))
            ->assertForbidden();
    }

    public function test_qr_rewrite_is_before_laravel_front_controller(): void
    {
        $contents = file_get_contents(public_path('.htaccess'));
        $qrRule = 'RewriteRule ^qr/([A-Za-z0-9]{10})$ /truy-xuat/$1 [R=301,L]';
        $frontController = 'RewriteRule ^ index.php [L]';

        $this->assertIsString($contents);
        $this->assertStringContainsString($qrRule, $contents);
        $this->assertLessThan(strpos($contents, $frontController), strpos($contents, $qrRule));
    }

    /** @return array{User, ProductionLot} */
    private function artisanLot(string $suffix): array
    {
        $user = User::factory()->create([
            'email' => "qr-{$suffix}@vcraft.test",
            'role' => User::ROLE_ARTISAN,
            'status' => User::STATUS_ACTIVE,
        ]);
        $workshop = Workshop::query()->create([
            'user_id' => $user->id,
            'name' => "Xưởng QR {$suffix}",
            'slug' => "xuong-qr-{$suffix}",
            'owner_name' => "Nghệ nhân {$suffix}",
            'style' => 'traditional',
            'short_intro' => 'Giới thiệu xưởng.',
            'family_history' => 'Lịch sử gia đình.',
            'address' => 'Bát Tràng, Hà Nội',
            'latitude' => 20.9769,
            'longitude' => 105.9134,
        ]);
        $lot = $workshop->productionLots()->create([
            'code' => 'BT-2026-'.($suffix === 'mot' ? '0001' : '0002'),
            'name' => "Lô kiểm thử {$suffix}",
            'story' => 'Câu chuyện lô gốm.',
            'quantity' => 100,
            'started_on' => '2026-12-01',
            'status' => ProductionLot::STATUS_IN_PROGRESS,
            'qr_token' => $suffix === 'mot' ? 'abc123def4' : 'xyz987wvu6',
        ]);

        return [$user, $lot];
    }
}
