<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Workshop;
use App\Services\ImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_three_jpeg_sizes_without_storing_the_original(): void
    {
        Storage::fake('public');
        $workshop = $this->workshop();
        $file = UploadedFile::fake()->image('anh-dien-thoai.png', 4000, 3000)->size(6000);

        $image = (new ImageService)->store($file, $workshop, 'workshops');

        Storage::disk('public')->assertExists($image->path_thumb);
        Storage::disk('public')->assertExists($image->path_medium);
        Storage::disk('public')->assertExists($image->path_large);
        $this->assertCount(3, Storage::disk('public')->allFiles("uploads/workshops/{$workshop->id}"));

        $this->assertSame(1600, $image->width);
        $this->assertSame(1200, $image->height);
        $this->assertSame(
            [400, 300],
            array_slice(getimagesize(Storage::disk('public')->path($image->path_thumb)), 0, 2),
        );
        $this->assertSame(
            [800, 600],
            array_slice(getimagesize(Storage::disk('public')->path($image->path_medium)), 0, 2),
        );
        $this->assertSame(
            [1600, 1200],
            array_slice(getimagesize(Storage::disk('public')->path($image->path_large)), 0, 2),
        );
        $this->assertSame(
            IMAGETYPE_JPEG,
            getimagesize(Storage::disk('public')->path($image->path_large))[2],
        );
        $this->assertLessThan(60 * 1024, Storage::disk('public')->size($image->path_thumb));
        $this->assertSame('anh-dien-thoai', $image->alt);
        $this->assertSame(0, $image->sort_order);
        $this->assertStringEndsWith('_thumb.jpg', $image->path_thumb);
        $this->assertStringEndsWith('_medium.jpg', $image->path_medium);
        $this->assertStringEndsWith('_large.jpg', $image->path_large);
    }

    private function workshop(): Workshop
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ARTISAN,
            'status' => User::STATUS_ACTIVE,
        ]);

        return Workshop::query()->create([
            'user_id' => $user->id,
            'name' => 'Xưởng kiểm thử',
            'slug' => 'xuong-kiem-thu-service',
            'owner_name' => $user->name,
            'style' => 'traditional',
            'short_intro' => 'Xưởng dùng cho kiểm thử ImageService.',
            'family_history' => 'Dữ liệu kiểm thử.',
            'address' => 'Bát Tràng, Hà Nội',
        ]);
    }
}
