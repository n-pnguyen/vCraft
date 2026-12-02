<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\ImageTestCase;

class ImageUploadTest extends ImageTestCase
{
    public function test_artisan_can_upload_multiple_workshop_images(): void
    {
        Storage::fake('public');
        $user = $this->artisanWithWorkshop();

        $response = $this->actingAs($user)->postJson(route('ajax.images.store'), [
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
            'images' => $images,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('images');
    }

    public function test_image_larger_than_ten_megabytes_is_rejected(): void
    {
        $user = $this->artisanWithWorkshop();
        $largeImage = UploadedFile::fake()->image('qua-lon.jpg', 100, 100)->size(10241);

        $this->actingAs($user)->postJson(route('ajax.images.store'), [
            'images' => [$largeImage],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('images.0');
    }

    public function test_guest_cannot_upload_images(): void
    {
        $this->postJson(route('ajax.images.store'), [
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
            'images' => [UploadedFile::fake()->image('xuong.jpg')],
        ])->assertForbidden();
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
}
