<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\ProductionLot;
use App\Models\User;
use App\Models\Workshop;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_hides_and_unhides_product_and_public_lot_and_logs_actions(): void
    {
        $this->withoutVite();
        $this->seed(CategorySeeder::class);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => User::STATUS_ACTIVE]);
        $artisan = User::factory()->create(['role' => User::ROLE_ARTISAN, 'status' => User::STATUS_ACTIVE]);
        $workshop = Workshop::create(['user_id' => $artisan->id, 'name' => 'Xưởng kiểm duyệt', 'slug' => 'xuong-kiem-duyet', 'owner_name' => 'Chủ hộ', 'style' => 'traditional', 'short_intro' => 'Giới thiệu', 'family_history' => 'Câu chuyện', 'address' => 'Bát Tràng', 'approved_at' => now()]);
        $lot = ProductionLot::factory()->create(['workshop_id' => $workshop->id, 'is_public' => true, 'hidden_by_admin' => false]);
        $product = Product::factory()->create(['workshop_id' => $workshop->id, 'production_lot_id' => $lot->id, 'name' => 'Bình kiểm duyệt', 'status' => 'published', 'hidden_by_admin' => false]);
        $this->get(route('products.index'))->assertSee('Bình kiểm duyệt');
        $this->actingAs($admin)->get(route('admin.moderation.index'))->assertOk()->assertSee('Bình kiểm duyệt');
        $this->patch(route('admin.moderation.hide', ['type' => 'san-pham', 'id' => $product->id]))->assertRedirect();
        $this->get(route('products.index'))->assertDontSee('Bình kiểm duyệt');
        $this->assertDatabaseHas('activity_logs', ['action' => 'content_hidden', 'subject_id' => $product->id, 'user_id' => $admin->id]);
        $this->patch(route('admin.moderation.hide', ['type' => 'lo', 'id' => $lot->id]))->assertRedirect();
        $this->get(route('trace.lot', $lot->qr_token))->assertNotFound();
        $this->patch(route('admin.moderation.unhide', ['type' => 'san-pham', 'id' => $product->id]))->assertRedirect();
        $this->assertFalse($product->fresh()->hidden_by_admin);
        $this->assertDatabaseHas('activity_logs', ['action' => 'content_unhidden', 'subject_id' => $product->id, 'user_id' => $admin->id]);
        $this->actingAs($artisan)->patch(route('admin.moderation.unhide', ['type' => 'lo', 'id' => $lot->id]))->assertForbidden();
        $this->actingAs($admin)->patch('/quan-tri/kiem-duyet/sai/1/an')->assertNotFound();
    }
}
