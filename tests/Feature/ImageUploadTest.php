<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\LotMilestone;
use App\Models\ProductionLot;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_artisan_can_upload_multiple_workshop_images(): void
    {
        Storage::fake('public');
        $user = $this->artisanWithWorkshop();

        $response = $this->actingAs($user)->postJson(route('ajax.images.store'), [
            'owner_type' => 'workshop',
            'owner_id' => $user->workshop->id,
            'images' => [
                UploadedFile::fake()->image('mat-tien.jpg', 2000, 1200),
                UploadedFile::fake()->image('ban-xoay.png', 1200, 1800),
            ],
        ]);

        $response->assertCreated()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['data' => [['id', 'thumb', 'medium', 'large', 'alt']]]);

        $this->assertDatabaseCount('images', 2);
        $this->assertSame([0, 1], Image::query()->orderBy('sort_order')->pluck('sort_order')->all());
        $this->assertCount(6, Storage::disk('public')->allFiles('uploads/workshops'));
    }

    public function test_fake_image_is_rejected_with_vietnamese_validation_error(): void
    {
        $user = $this->artisanWithWorkshop();
        $fakeImage = UploadedFile::fake()->create('tai-lieu.jpg', 100, 'application/pdf');

        $this->actingAs($user)->postJson(route('ajax.images.store'), [
            'owner_type' => 'workshop',
            'owner_id' => $user->workshop->id,
            'images' => [$fakeImage],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('images.0');
    }

    public function test_more_than_twenty_images_are_rejected(): void
    {
        $user = $this->artisanWithWorkshop();
        $images = array_map(
            fn (int $index) => UploadedFile::fake()->image("anh-{$index}.jpg", 20, 20),
            range(1, 21),
        );

        $this->actingAs($user)->postJson(route('ajax.images.store'), [
            'owner_type' => 'workshop',
            'owner_id' => $user->workshop->id,
            'images' => $images,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('images');
    }

    public function test_image_larger_than_ten_megabytes_is_rejected(): void
    {
        $user = $this->artisanWithWorkshop();
        $largeImage = UploadedFile::fake()->image('qua-lon.jpg', 100, 100)->size(10241);

        $this->actingAs($user)->postJson(route('ajax.images.store'), [
            'owner_type' => 'workshop',
            'owner_id' => $user->workshop->id,
            'images' => [$largeImage],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('images.0');
    }

    public function test_guest_cannot_upload_images(): void
    {
        $this->postJson(route('ajax.images.store'), [
            'owner_type' => 'workshop',
            'owner_id' => 1,
            'images' => [UploadedFile::fake()->image('xuong.jpg')],
        ])->assertUnauthorized();
    }

    public function test_buyer_cannot_upload_workshop_images(): void
    {
        $buyer = User::factory()->create([
            'role' => User::ROLE_BUYER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($buyer)->postJson(route('ajax.images.store'), [
            'owner_type' => 'workshop',
            'owner_id' => 1,
            'images' => [UploadedFile::fake()->image('xuong.jpg')],
        ])->assertForbidden();
    }

    public function test_artisan_cannot_upload_images_for_another_workshop(): void
    {
        $artisan = $this->artisanWithWorkshop();
        $otherArtisan = $this->artisanWithWorkshop();

        $this->actingAs($artisan)->postJson(route('ajax.images.store'), [
            'owner_type' => 'workshop',
            'owner_id' => $otherArtisan->workshop->id,
            'images' => [UploadedFile::fake()->image('xuong-khac.jpg')],
        ])->assertForbidden();

        $this->assertDatabaseCount('images', 0);
    }

    public function test_artisan_can_upload_images_for_own_lot_milestone(): void
    {
        Storage::fake('public');
        $artisan = $this->artisanWithWorkshop();
        $milestone = $this->milestoneFor($artisan->workshop, 'BT-TEST-0001', 'testlot001');

        $this->actingAs($artisan)->postJson(route('ajax.images.store'), [
            'owner_type' => 'lot_milestone',
            'owner_id' => $milestone->id,
            'images' => [UploadedFile::fake()->image('tao-hinh.jpg', 1200, 800)],
        ])->assertCreated();

        $this->assertDatabaseHas('images', [
            'imageable_type' => LotMilestone::class,
            'imageable_id' => $milestone->id,
        ]);
        $this->assertCount(3, Storage::disk('public')->allFiles('uploads/lot-milestones'));
    }

    public function test_artisan_cannot_upload_images_for_another_workshop_milestone(): void
    {
        $artisan = $this->artisanWithWorkshop();
        $otherArtisan = $this->artisanWithWorkshop();
        $milestone = $this->milestoneFor($otherArtisan->workshop, 'BT-TEST-0002', 'testlot002');

        $this->actingAs($artisan)->postJson(route('ajax.images.store'), [
            'owner_type' => 'lot_milestone',
            'owner_id' => $milestone->id,
            'images' => [UploadedFile::fake()->image('moc-xuong-khac.jpg')],
        ])->assertForbidden();

        $this->assertDatabaseCount('images', 0);
    }

    public function test_invalid_owner_type_is_rejected(): void
    {
        $artisan = $this->artisanWithWorkshop();

        $this->actingAs($artisan)->postJson(route('ajax.images.store'), [
            'owner_type' => 'news',
            'owner_id' => $artisan->workshop->id,
            'images' => [UploadedFile::fake()->image('tin-tuc.jpg')],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('owner_type');
    }

    private function artisanWithWorkshop(): User
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ARTISAN,
            'status' => User::STATUS_ACTIVE,
        ]);

        Workshop::query()->create([
            'user_id' => $user->id,
            'name' => 'Xưởng kiểm thử',
            'slug' => 'xuong-kiem-thu-'.$user->id,
            'owner_name' => $user->name,
            'style' => 'traditional',
            'short_intro' => 'Xưởng dùng cho kiểm thử upload ảnh.',
            'family_history' => 'Dữ liệu kiểm thử.',
            'address' => 'Bát Tràng, Hà Nội',
        ]);

        return $user;
    }

    private function milestoneFor(Workshop $workshop, string $code, string $qrToken): LotMilestone
    {
        $lot = ProductionLot::query()->create([
            'workshop_id' => $workshop->id,
            'code' => $code,
            'name' => 'Lô kiểm thử ảnh',
            'story' => 'Dữ liệu kiểm thử quyền sở hữu ảnh mốc.',
            'quantity' => 10,
            'started_on' => '2026-12-01',
            'status' => 'in_progress',
            'qr_token' => $qrToken,
        ]);

        return LotMilestone::query()->create([
            'production_lot_id' => $lot->id,
            'stage' => 'tao_hinh',
            'title' => 'Tạo hình',
            'happened_on' => '2026-12-01',
            'description' => 'Mốc kiểm thử upload ảnh.',
            'sort_order' => 1,
        ]);
    }
}
