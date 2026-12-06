<?php

namespace Tests\Feature;

use App\Models\MaterialBatch;
use App\Models\ProductionLot;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArtisanLotManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-06 10:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_artisan_can_create_material_and_lot_with_generated_codes_and_link(): void
    {
        [$user, $workshop] = $this->artisanContext('mot');

        $this->actingAs($user)->post(route('artisan.materials.store'), $this->materialData())
            ->assertRedirect();
        $material = MaterialBatch::query()->firstOrFail();

        $this->actingAs($user)->post(route('artisan.lots.store'), [
            ...$this->lotData(),
            'material_batch_ids' => [$material->id],
        ])->assertRedirect();

        $lot = ProductionLot::query()->firstOrFail();
        $this->assertSame($workshop->id, $lot->workshop_id);
        $this->assertMatchesRegularExpression('/^BT-2026-\d{4}$/', $lot->code);
        $this->assertMatchesRegularExpression('/^NL-2026-\d{4}$/', $material->code);
        $this->assertSame(10, strlen($lot->qr_token));
        $this->assertSame(10, strlen($material->qr_token));
        $this->assertTrue($lot->materialBatches->contains($material));
    }

    public function test_artisan_cannot_link_or_manage_another_workshops_data(): void
    {
        [$firstUser] = $this->artisanContext('mot');
        [, $secondWorkshop] = $this->artisanContext('hai');
        $material = $this->material($secondWorkshop, 'NL-2026-9001', 'material01');
        $lot = $this->lot($secondWorkshop, 'BT-2026-9001', 'otherlot01');

        $this->actingAs($firstUser)->post(route('artisan.lots.store'), [
            ...$this->lotData(),
            'material_batch_ids' => [$material->id],
        ])->assertSessionHasErrors('material_batch_ids.0');
        $this->actingAs($firstUser)->get(route('artisan.lots.edit', $lot))->assertForbidden();
        $this->actingAs($firstUser)->delete(route('artisan.lots.destroy', $lot))->assertForbidden();
        $this->actingAs($firstUser)->get(route('artisan.materials.edit', $material))->assertForbidden();
        $this->actingAs($firstUser)->delete(route('artisan.materials.destroy', $material))->assertForbidden();
    }

    public function test_milestone_date_before_previous_returns_422(): void
    {
        [$user, $workshop] = $this->artisanContext('mot');
        $lot = $this->lot($workshop, 'BT-2026-0001', 'milestone1');

        $this->actingAs($user)->postJson(route('ajax.milestones.store', $lot), $this->milestoneData('2026-12-03'))
            ->assertCreated();
        $this->actingAs($user)->postJson(route('ajax.milestones.store', $lot), $this->milestoneData('2026-12-02'))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('happened_on')
            ->assertJsonPath('errors.happened_on.0', 'Ngày của mốc không được sớm hơn mốc trước.');
    }

    public function test_artisan_cannot_change_another_workshops_milestone(): void
    {
        [$firstUser] = $this->artisanContext('mot');
        [, $secondWorkshop] = $this->artisanContext('hai');
        $lot = $this->lot($secondWorkshop, 'BT-2026-0002', 'milestone2');
        $milestone = $lot->milestones()->create([
            ...$this->milestoneData('2026-12-03'),
            'sort_order' => 1,
        ]);

        $this->actingAs($firstUser)->putJson(route('ajax.milestones.update', $milestone), $this->milestoneData('2026-12-04'))
            ->assertForbidden();
        $this->actingAs($firstUser)->deleteJson(route('ajax.milestones.destroy', $milestone))
            ->assertForbidden();
    }

    public function test_deleting_milestone_removes_images_through_image_service(): void
    {
        Storage::fake('public');
        [$user, $workshop] = $this->artisanContext('mot');
        $lot = $this->lot($workshop, 'BT-2026-0003', 'milestone3');
        $milestone = $lot->milestones()->create([
            ...$this->milestoneData('2026-12-03'),
            'sort_order' => 1,
        ]);
        $image = $milestone->images()->create($this->imageData('lot-milestones/1'));
        foreach ([$image->path_thumb, $image->path_medium, $image->path_large] as $path) {
            Storage::disk('public')->put($path, 'image');
        }

        $this->actingAs($user)->deleteJson(route('ajax.milestones.destroy', $milestone))->assertNoContent();

        $this->assertDatabaseMissing('lot_milestones', ['id' => $milestone->id]);
        $this->assertDatabaseMissing('images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing($image->path_thumb);
        Storage::disk('public')->assertMissing($image->path_medium);
        Storage::disk('public')->assertMissing($image->path_large);
    }

    public function test_lot_cannot_be_published_until_c04_conditions_are_met(): void
    {
        [$user, $workshop] = $this->artisanContext('mot');
        $lot = $this->lot($workshop, 'BT-2026-0004', 'publish001');

        $this->actingAs($user)->patch(route('artisan.lots.publish', $lot))
            ->assertSessionHasErrors('is_public');
        $this->assertFalse($lot->refresh()->is_public);

        $material = $this->material($workshop, 'NL-2026-0001', 'material02');
        $lot->materialBatches()->attach($material);
        foreach ([1, 2, 3] as $order) {
            $milestone = $lot->milestones()->create([
                ...$this->milestoneData("2026-12-0{$order}"),
                'sort_order' => $order,
            ]);
            $milestone->images()->create($this->imageData("lot-milestones/{$order}"));
        }

        $this->actingAs($user)->patch(route('artisan.lots.publish', $lot))
            ->assertRedirect(route('artisan.lots.edit', $lot));
        $this->assertTrue($lot->refresh()->is_public);
    }

    public function test_lot_and_material_indexes_render_for_artisan(): void
    {
        [$user, $workshop] = $this->artisanContext('mot');
        $material = $this->material($workshop, 'NL-2026-0002', 'material03');
        $lot = $this->lot($workshop, 'BT-2026-0005', 'renderlot1');
        $lot->materialBatches()->attach($material);
        $lot->milestones()->create([
            ...$this->milestoneData('2026-12-03'),
            'sort_order' => 1,
        ]);

        $this->actingAs($user)->withoutVite()->get(route('artisan.lots.index'))->assertOk();
        $this->actingAs($user)->withoutVite()->get(route('artisan.materials.index'))->assertOk();
        $this->actingAs($user)->withoutVite()->get(route('artisan.lots.create'))->assertOk();
        $this->actingAs($user)->withoutVite()->get(route('artisan.lots.edit', $lot))->assertOk();
        $this->actingAs($user)->withoutVite()->get(route('artisan.materials.create'))->assertOk();
        $this->actingAs($user)->withoutVite()->get(route('artisan.materials.edit', $material))->assertOk();
    }

    /** @return array{User, Workshop} */
    private function artisanContext(string $suffix): array
    {
        $user = User::factory()->create([
            'email' => "artisan-{$suffix}@vcraft.test",
            'role' => 'artisan',
            'status' => 'active',
        ]);
        $workshop = Workshop::query()->create([
            'user_id' => $user->id,
            'name' => "Xưởng {$suffix}",
            'slug' => "xuong-{$suffix}",
            'owner_name' => "Nghệ nhân {$suffix}",
            'style' => 'traditional',
            'short_intro' => 'Giới thiệu xưởng.',
            'family_history' => 'Lịch sử gia đình.',
            'address' => 'Bát Tràng, Hà Nội',
        ]);

        return [$user, $workshop];
    }

    /** @return array<string, mixed> */
    private function materialData(): array
    {
        return [
            'material_type' => 'dat_set',
            'source_location' => 'Bát Tràng, Hà Nội',
            'supplier' => 'Hợp tác xã đất sét',
            'received_on' => '2026-12-01',
            'quantity_note' => '500 kg',
            'description' => 'Đất sét trắng đã lọc.',
        ];
    }

    /** @return array<string, mixed> */
    private function lotData(): array
    {
        return [
            'name' => 'Lô bình men lam',
            'story' => 'Câu chuyện sản xuất lô bình men lam.',
            'quantity' => 20,
            'started_on' => '2026-12-01',
            'finished_on' => null,
            'status' => ProductionLot::STATUS_IN_PROGRESS,
        ];
    }

    /** @return array<string, mixed> */
    private function milestoneData(string $date): array
    {
        return [
            'stage' => 'tao_hinh',
            'title' => 'Tạo hình sản phẩm',
            'happened_on' => $date,
            'description' => 'Vuốt và chỉnh dáng sản phẩm.',
        ];
    }

    private function lot(Workshop $workshop, string $code, string $token): ProductionLot
    {
        return $workshop->productionLots()->create([
            ...$this->lotData(),
            'code' => $code,
            'qr_token' => $token,
        ]);
    }

    private function material(Workshop $workshop, string $code, string $token): MaterialBatch
    {
        return $workshop->materialBatches()->create([
            ...$this->materialData(),
            'code' => $code,
            'qr_token' => $token,
        ]);
    }

    /** @return array<string, mixed> */
    private function imageData(string $folder): array
    {
        return [
            'path_thumb' => "uploads/{$folder}/thumb.jpg",
            'path_medium' => "uploads/{$folder}/medium.jpg",
            'path_large' => "uploads/{$folder}/large.jpg",
            'width' => 1200,
            'height' => 800,
            'size_kb' => 100,
            'alt' => 'Ảnh kiểm thử',
            'sort_order' => 0,
        ];
    }
}
