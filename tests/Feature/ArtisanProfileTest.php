<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Image;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArtisanProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_artisan_can_update_profile_location_open_status_and_categories(): void
    {
        [$user, $workshop] = $this->artisanWithWorkshop('mot');
        $category = Category::query()->create(['name' => 'Ấm chén', 'slug' => 'am-chen']);

        $this->actingAs($user)->put(route('artisan.profile.update'), [
            'name' => 'Xưởng gốm mới',
            'owner_name' => 'Nghệ nhân Một',
            'style' => 'traditional',
            'short_intro' => 'Giới thiệu đã cập nhật.',
            'family_history' => 'Gia đình có nhiều đời làm gốm.',
            'founded_year' => 1980,
            'generations' => 3,
            'address' => 'Bát Tràng, Hà Nội',
            'latitude' => 20.9769000,
            'longitude' => 105.9134000,
            'is_open_for_visit' => '1',
            'opening_time' => '08:00',
            'closing_time' => '17:00',
            'opening_days' => 'T2–CN',
            'experience_info' => 'Trải nghiệm vuốt gốm.',
            'video_url' => 'https://www.youtube.com/watch?v=test',
            'categories' => [$category->id],
        ])->assertRedirect(route('artisan.profile.edit'));

        $workshop->refresh();
        $this->assertSame('Xưởng gốm mới', $workshop->name);
        $this->assertTrue($workshop->is_open_for_visit);
        $this->assertSame('20.9769000', $workshop->latitude);
        $this->assertSame('08:00–17:00, T2–CN', $workshop->opening_hours);
        $this->assertTrue($workshop->categories->contains($category));
    }

    public function test_opening_hours_form_preselects_existing_d22_value(): void
    {
        [$user, $workshop] = $this->artisanWithWorkshop('ong-ly');
        $workshop->update(['opening_hours' => '08:00–18:00, T2–T7']);

        $this->actingAs($user)->get(route('artisan.profile.edit'))
            ->assertOk()
            ->assertSee('name="opening_time"', false)
            ->assertSee('value="08:00" selected', false)
            ->assertSee('name="closing_time"', false)
            ->assertSee('value="18:00" selected', false)
            ->assertSee('name="opening_days"', false)
            ->assertSee('value="T2–T7" selected', false);
    }

    public function test_profile_rejects_closing_time_before_opening_time(): void
    {
        [$user] = $this->artisanWithWorkshop('gio-sai');
        $category = Category::query()->create(['name' => 'Bát đĩa', 'slug' => 'bat-dia']);

        $this->actingAs($user)
            ->from(route('artisan.profile.edit'))
            ->put(route('artisan.profile.update'), $this->profilePayload($category, [
                'opening_time' => '17:00',
                'closing_time' => '08:00',
                'opening_days' => 'T2–T7',
            ]))
            ->assertRedirect(route('artisan.profile.edit'))
            ->assertSessionHasErrors(['closing_time']);
    }

    public function test_profile_rejects_coordinates_outside_bat_trang(): void
    {
        [$user] = $this->artisanWithWorkshop('mot');
        $category = Category::query()->create(['name' => 'Bình lọ', 'slug' => 'binh-lo']);

        $this->actingAs($user)->from(route('artisan.profile.edit'))->put(route('artisan.profile.update'), [
            'name' => 'Xưởng Một', 'owner_name' => 'Một', 'style' => 'modern',
            'short_intro' => 'Giới thiệu', 'family_history' => 'Lịch sử', 'address' => 'Bát Tràng',
            'latitude' => 21.5, 'longitude' => 106.5, 'categories' => [$category->id],
        ])->assertRedirect(route('artisan.profile.edit'))->assertSessionHasErrors(['latitude', 'longitude']);
    }

    public function test_artisan_can_upload_and_delete_own_workshop_image(): void
    {
        Storage::fake('public');
        [$user, $workshop] = $this->artisanWithWorkshop('mot');

        $this->actingAs($user)->postJson(route('artisan.gallery.store'), [
            'owner_type' => 'workshop', 'owner_id' => $workshop->id,
            'images' => [UploadedFile::fake()->image('xuong.jpg', 2000, 1200)],
        ])->assertCreated();

        $image = Image::query()->firstOrFail();
        $this->assertCount(3, Storage::disk('public')->allFiles('uploads/workshops'));
        $this->actingAs($user)->delete(route('artisan.gallery.destroy', $image))->assertRedirect();
        $this->assertDatabaseMissing('images', ['id' => $image->id]);
        $this->assertCount(0, Storage::disk('public')->allFiles('uploads/workshops'));
    }

    public function test_artisan_cannot_delete_another_workshops_image_or_certificate(): void
    {
        [$firstUser] = $this->artisanWithWorkshop('mot');
        [, $secondWorkshop] = $this->artisanWithWorkshop('hai');
        $image = $secondWorkshop->images()->create([
            'path_thumb' => 'thumb.jpg', 'path_medium' => 'medium.jpg', 'path_large' => 'large.jpg',
            'width' => 100, 'height' => 100, 'size_kb' => 10, 'alt' => 'Ảnh', 'sort_order' => 0,
        ]);
        $certificate = $secondWorkshop->certificates()->create(['title' => 'Chứng nhận', 'file_path' => 'certificate.pdf']);

        $this->actingAs($firstUser)->delete(route('artisan.gallery.destroy', $image))->assertForbidden();
        $this->actingAs($firstUser)->delete(route('artisan.certificates.destroy', $certificate))->assertForbidden();
    }

    public function test_artisan_can_create_pdf_and_image_certificates(): void
    {
        Storage::fake('public');
        [$user] = $this->artisanWithWorkshop('mot');

        $this->actingAs($user)->post(route('artisan.certificates.store'), [
            'title' => 'Chứng nhận PDF', 'issuer' => 'Ban quản lý', 'issued_on' => '2026-12-01',
            'file' => UploadedFile::fake()->create('chung-nhan.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('artisan.certificates.index'));

        $this->actingAs($user)->post(route('artisan.certificates.store'), [
            'title' => 'Chứng nhận ảnh',
            'file' => UploadedFile::fake()->image('chung-nhan.png', 1800, 1200),
        ])->assertRedirect(route('artisan.certificates.index'));

        $this->assertDatabaseCount('certificates', 2);
        $paths = Certificate::query()->pluck('file_path');
        $this->assertTrue($paths->contains(fn (string $path) => str_ends_with($path, '.pdf')));
        $this->assertTrue($paths->contains(fn (string $path) => str_ends_with($path, '.jpg')));
        $paths->each(fn (string $path) => Storage::disk('public')->assertExists($path));
    }

    /** @return array<string, mixed> */
    private function profilePayload(Category $category, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Xưởng kiểm thử',
            'owner_name' => 'Nghệ nhân kiểm thử',
            'style' => 'traditional',
            'short_intro' => 'Giới thiệu xưởng.',
            'family_history' => 'Lịch sử gia đình.',
            'address' => 'Bát Tràng, Hà Nội',
            'latitude' => 20.9769,
            'longitude' => 105.9134,
            'categories' => [$category->id],
        ], $overrides);
    }

    /** @return array{User, Workshop} */
    private function artisanWithWorkshop(string $suffix): array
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
            'latitude' => 20.9769,
            'longitude' => 105.9134,
        ]);

        return [$user, $workshop];
    }
}
