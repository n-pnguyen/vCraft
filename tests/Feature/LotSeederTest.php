<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\LotMilestone;
use App\Models\MaterialBatch;
use App\Models\ProductionLot;
use Database\Seeders\CategorySeeder;
use Database\Seeders\LotSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WorkshopSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

// 4 lô thật docs/08 mục 2.6, 3.6: ảnh mốc qua ImageService (D21, T08), công khai qua publish() (C04)
class LotSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
        $this->seed([UserSeeder::class, CategorySeeder::class, WorkshopSeeder::class]);
    }

    // Chạy thật 26 ảnh mốc (~20s do GD resize)
    public function test_seeds_four_public_lots_with_materials_and_milestone_images(): void
    {
        $this->seed(LotSeeder::class);

        $lots = ProductionLot::with(['workshop', 'materialBatches', 'milestones.images'])->orderBy('code')->get();

        $this->assertSame(['BT-2026-0001', 'BT-2026-0002', 'BT-2026-0003', 'BT-2026-0004'], $lots->pluck('code')->all());
        $this->assertSame(['bxml202611', 'bxtr202610', 'ollogo2611', 'olgift2610'], $lots->pluck('qr_token')->all());
        $this->assertSame(
            ['lo-gom-co-ba-xoan', 'lo-gom-co-ba-xoan', 'xuong-gom-ong-ly', 'xuong-gom-ong-ly'],
            $lots->pluck('workshop.slug')->all()
        );
        $this->assertSame([7, 6, 7, 6], $lots->map(fn ($lot) => $lot->milestones->count())->all());
        $this->assertSame(
            ['NL-2026-0002', 'NL-2026-0001', 'NL-2026-0004', 'NL-2026-0003'],
            $lots->map(fn ($lot) => $lot->materialBatches->pluck('code')->implode(','))->all()
        );

        foreach ($lots as $lot) {
            $this->assertTrue($lot->is_public, $lot->code);
            $this->assertFalse($lot->hidden_by_admin, $lot->code);
            $this->assertSame(ProductionLot::STATUS_COMPLETED, $lot->status);
            // Lô nguyên liệu cùng hộ với lô sản xuất
            $this->assertTrue($lot->materialBatches->every(fn ($m) => $m->workshop_id === $lot->workshop_id));
        }

        $this->assertSame(
            ['nlbx202609', 'nlbx202610', 'nlol202609', 'nlol202610'],
            MaterialBatch::orderBy('code')->pluck('qr_token')->all()
        );

        // T01: mốc đúng thứ tự, ngày không giảm, không sau hôm nay
        $first = $lots->first()->milestones->sortBy('sort_order')->values();
        $this->assertSame(range(1, 7), $first->pluck('sort_order')->all());
        $this->assertSame('ve_hoa_van', $first[4]->stage);
        $this->assertSame('2026-11-09', $first[4]->happened_on->toDateString());

        LotMilestone::all()->each(function (LotMilestone $milestone) {
            $this->assertLessThanOrEqual(now()->toDateString(), $milestone->happened_on->toDateString());
        });

        // Mỗi mốc 1 ảnh, đủ 3 cỡ, alt theo manifest
        $this->assertSame(26, Image::where('imageable_type', (new LotMilestone)->getMorphClass())->count());
        foreach (Image::all() as $image) {
            Storage::disk('public')->assertExists([$image->path_thumb, $image->path_medium, $image->path_large]);
            $this->assertStringStartsWith('uploads/lot-milestones/', $image->path_large);
            $this->assertStringStartsWith('Ảnh minh họa công đoạn', $image->alt);
        }
    }

    public function test_missing_milestone_image_or_unknown_key_throws_before_writing(): void
    {
        $cases = [
            // Chỉ 1 dòng → các mốc còn lại thiếu ảnh
            [['file' => 'anh.jpg', 'owner' => 'lot_milestone', 'key' => 'BT-2026-0001#1', 'sort' => 0, 'alt' => 'Ảnh thử'], 'BT-2026-0001#2'],
            [['file' => 'anh.jpg', 'owner' => 'lot_milestone', 'key' => 'BT-2026-0001#99', 'sort' => 0, 'alt' => 'Ảnh thử'], 'BT-2026-0001#99'],
            [['file' => 'khong-co.jpg', 'owner' => 'lot_milestone', 'key' => 'BT-2026-0001#1', 'sort' => 0, 'alt' => 'Ảnh thử'], 'khong-co.jpg'],
        ];

        foreach ($cases as [$row, $message]) {
            $dir = $this->manifestDir([$row]);
            $seeder = $this->app->make(LotSeeder::class);
            $seeder->sourceDir = $dir;

            try {
                $this->app->call([$seeder, 'run']);
                $this->fail("Không ném lỗi cho {$message}");
            } catch (RuntimeException $e) {
                $this->assertStringContainsString($message, $e->getMessage());
            } finally {
                File::deleteDirectory($dir);
            }
        }

        $this->assertSame(0, ProductionLot::count());
        $this->assertSame(0, MaterialBatch::count());
        $this->assertSame(0, Image::count());
    }

    private function manifestDir(array $rows): string
    {
        $dir = storage_path('framework/testing/seed-lots-'.uniqid());
        File::ensureDirectoryExists($dir);
        File::copy(database_path('seeders/images/ba-xoan-xuong.jpg'), $dir.'/anh.jpg');
        File::put($dir.'/manifest.json', json_encode($rows));

        return $dir;
    }
}
