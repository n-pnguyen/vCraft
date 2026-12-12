<?php

namespace Tests\Feature\Public;

use App\Models\Category;
use App\Models\LotMilestone;
use App\Models\MaterialBatch;
use App\Models\Product;
use App\Models\ProductionLot;
use App\Models\User;
use App\Models\Workshop;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LotTraceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void { parent::setUp(); $this->withoutVite(); $this->seed(CategorySeeder::class); }

    public function test_public_lot_shows_its_story_milestones_materials_and_visible_products(): void
    {
        $workshop = $this->workshop();
        $lot = ProductionLot::factory()->create(['workshop_id' => $workshop->id, 'is_public' => true, 'hidden_by_admin' => false, 'name' => 'Lô gốm thử']);
        LotMilestone::factory()->create(['production_lot_id' => $lot->id, 'title' => 'Nung lò', 'happened_on' => '2026-11-20']);
        $material = MaterialBatch::create(['workshop_id' => $workshop->id, 'code' => 'NL-TEST-01', 'material_type' => 'dat_set', 'source_location' => 'Đất Bát Tràng', 'received_on' => '2026-11-01', 'qr_token' => 'matTest001']);
        $lot->materialBatches()->attach($material->id);
        Product::factory()->create(['workshop_id' => $workshop->id, 'production_lot_id' => $lot->id, 'category_id' => Category::firstOrFail()->id, 'name' => 'Bình công khai', 'status' => 'published', 'hidden_by_admin' => false]);
        Product::factory()->create(['workshop_id' => $workshop->id, 'production_lot_id' => $lot->id, 'category_id' => Category::firstOrFail()->id, 'name' => 'Bình bị ẩn', 'status' => 'hidden', 'hidden_by_admin' => false]);

        $this->get(route('trace.lot', $lot->qr_token))->assertOk()->assertSee('Lô gốm thử')->assertSee('Nung lò')
            ->assertSee('20/11/2026')->assertSee('Đất Bát Tràng')->assertSee('Bình công khai')->assertDontSee('Bình bị ẩn')
            ->assertSee('property="og:title"', false);
    }

    public function test_non_public_hidden_or_inactive_lots_return_not_found(): void
    {
        $workshop = $this->workshop();
        foreach ([['is_public' => false, 'hidden_by_admin' => false], ['is_public' => true, 'hidden_by_admin' => true]] as $state) {
            $lot = ProductionLot::factory()->create($state + ['workshop_id' => $workshop->id]);
            $this->get(route('trace.lot', $lot->qr_token))->assertNotFound();
        }
        $lot = ProductionLot::factory()->create(['workshop_id' => $workshop->id, 'is_public' => true, 'hidden_by_admin' => false]);
        $workshop->user->update(['status' => User::STATUS_LOCKED]);
        $this->get(route('trace.lot', $lot->qr_token))->assertNotFound();
        $this->get('/truy-xuat/khongtontai')->assertNotFound();
    }

    public function test_material_trace_shows_only_public_lots_from_active_workshops(): void
    {
        $workshop = $this->workshop();
        $material = MaterialBatch::create(['workshop_id' => $workshop->id, 'code' => 'NL-TRACE-01', 'material_type' => 'dat_set', 'source_location' => 'Đất Bát Tràng', 'received_on' => '2026-11-01', 'qr_token' => 'matTrace01']);
        $public = ProductionLot::factory()->create(['workshop_id' => $workshop->id, 'name' => 'Lô công khai', 'is_public' => true, 'hidden_by_admin' => false]);
        $private = ProductionLot::factory()->create(['workshop_id' => $workshop->id, 'name' => 'Lô riêng tư', 'is_public' => false, 'hidden_by_admin' => false]);
        $material->productionLots()->attach([$public->id, $private->id]);

        $this->get(route('trace.material', $material->qr_token))->assertOk()->assertSee('Đất Bát Tràng')->assertSee('Lô công khai')->assertDontSee('Lô riêng tư')->assertSee(route('trace.lot', $public->qr_token));
        $this->get(route('trace.lot', $public->qr_token))->assertOk()->assertSee(route('trace.material', $material->qr_token));
        $workshop->user->update(['status' => User::STATUS_LOCKED]);
        $this->get(route('trace.material', $material->qr_token))->assertNotFound();
        $this->get('/nguyen-lieu/khongtontai')->assertNotFound();
    }

    private function workshop(): Workshop
    {
        $user = User::factory()->create(['role' => User::ROLE_ARTISAN, 'status' => User::STATUS_ACTIVE]);
        return Workshop::create(['user_id' => $user->id, 'name' => 'Xưởng thử', 'slug' => 'xuong-'.$user->id, 'owner_name' => 'Chủ hộ', 'style' => 'traditional', 'short_intro' => 'Giới thiệu', 'family_history' => 'Câu chuyện', 'address' => 'Bát Tràng', 'approved_at' => now()]);
    }
}
