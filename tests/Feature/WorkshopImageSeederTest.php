<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\Workshop;
use Database\Seeders\CategorySeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WorkshopImageSeeder;
use Database\Seeders\WorkshopSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

// D21: ảnh mẫu hộ đi qua ImageService, đúng thứ tự và alt theo manifest (S1-4, T08)
class WorkshopImageSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
        $this->seed([UserSeeder::class, CategorySeeder::class, WorkshopSeeder::class]);
    }

    // Seed 2 lần (mỗi lần ~20s do GD resize 24 ảnh): lần 2 phải xóa sạch tệp của lần 1
    public function test_every_approved_workshop_gets_images_in_manifest_order_and_reseed_cleans_files(): void
    {
        $this->seed(WorkshopImageSeeder::class);
        $filesAfterFirstRun = count(Storage::disk('public')->allFiles('uploads/workshops'));
        Image::query()->delete();
        $this->seed(WorkshopImageSeeder::class);
        $this->assertSame($filesAfterFirstRun, count(Storage::disk('public')->allFiles('uploads/workshops')));

        $manifest = collect(json_decode(File::get(database_path('seeders/images/manifest.json')), true))
            ->where('owner', 'workshop');

        Workshop::whereNotNull('approved_at')->get()->each(function (Workshop $workshop) {
            $this->assertGreaterThanOrEqual(1, $workshop->images()->count(), $workshop->slug);
        });
        $this->assertSame(0, Workshop::where('slug', 'gom-dat-moi')->firstOrFail()->images()->count());
        $this->assertSame($manifest->count(), Image::count());

        $baXoan = Workshop::where('slug', 'lo-gom-co-ba-xoan')->firstOrFail();
        $expected = $manifest->where('key', 'lo-gom-co-ba-xoan')->sortBy('sort')->values();
        $images = $baXoan->images()->get();

        $this->assertSame(range(0, 7), $images->pluck('sort_order')->all());
        $this->assertSame($expected->pluck('alt')->all(), $images->pluck('alt')->all());

        foreach ($images as $image) {
            Storage::disk('public')->assertExists([$image->path_thumb, $image->path_medium, $image->path_large]);
        }
    }

    public function test_missing_file_unknown_slug_and_pending_workshop_throw_clear_errors(): void
    {
        $cases = [
            ['khong-co.jpg', 'lo-gom-co-ba-xoan', 'khong-co.jpg'],
            ['anh.jpg', 'ho-khong-ton-tai', 'ho-khong-ton-tai'],
            ['anh.jpg', 'gom-dat-moi', 'chưa được duyệt'],
        ];

        foreach ($cases as [$file, $slug, $message]) {
            $dir = $this->manifestDir([[
                'file' => $file, 'owner' => 'workshop', 'key' => $slug, 'sort' => 0, 'alt' => 'Ảnh thử',
            ]]);

            $seeder = $this->app->make(WorkshopImageSeeder::class);
            $seeder->sourceDir = $dir;

            try {
                $this->app->call([$seeder, 'run']);
                $this->fail("Không ném lỗi cho {$file} / {$slug}");
            } catch (RuntimeException $e) {
                $this->assertStringContainsString($message, $e->getMessage());
            } finally {
                File::deleteDirectory($dir);
            }
        }

        $this->assertSame(0, Image::count());
    }

    private function manifestDir(array $rows): string
    {
        $dir = storage_path('framework/testing/seed-images-'.uniqid());
        File::ensureDirectoryExists($dir);
        File::copy(database_path('seeders/images/ba-xoan-xuong.jpg'), $dir.'/anh.jpg');
        File::put($dir.'/manifest.json', json_encode($rows));

        return $dir;
    }
}
