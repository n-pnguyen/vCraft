<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// D22 (A07, A08): đơn đăng ký hộ dùng chung ô chọn giờ mở cửa với hồ sơ xưởng
class ArtisanApplicationOpeningHoursTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function payload(array $overrides = []): array
    {
        $category = Category::create(['name' => 'Bình lọ', 'slug' => 'binh-lo']);

        return array_merge([
            'name' => 'Nguyễn Văn Gốm',
            'email' => 'donmoi@vcraft.test',
            'phone' => '0912345678',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'workshop_name' => 'Xưởng Gốm Đơn Mới',
            'style' => 'traditional',
            'short_intro' => 'Hộ gửi đơn đăng ký',
            'family_history' => 'Ba đời làm gốm',
            'address' => 'Bát Tràng, Gia Lâm, Hà Nội',
            'latitude' => 20.975,
            'longitude' => 105.913,
            'categories' => [$category->id],
            'membership_proof' => UploadedFile::fake()->image('giay.jpg'),
        ], $overrides);
    }

    private function savedOpeningHours(): ?string
    {
        return User::where('email', 'donmoi@vcraft.test')->firstOrFail()->workshop->opening_hours;
    }

    public function test_form_shows_opening_hours_selects(): void
    {
        $this->get(route('register.artisan'))
            ->assertOk()
            ->assertSee('id="opening_time"', false)
            ->assertSee('id="closing_time"', false)
            ->assertSee('id="opening_days"', false)
            ->assertDontSee('name="opening_hours"', false);
    }

    public function test_valid_selection_is_saved_in_d22_format(): void
    {
        $this->post(route('register.artisan.store'), $this->payload([
            'opening_time' => '08:00',
            'closing_time' => '17:00',
            'opening_days' => 'T2–CN',
        ]))->assertRedirect(route('login'));

        $this->assertSame('08:00–17:00, T2–CN', $this->savedOpeningHours());
    }

    public function test_closing_time_not_after_opening_time_is_rejected(): void
    {
        $this->post(route('register.artisan.store'), $this->payload([
            'opening_time' => '17:00',
            'closing_time' => '17:00',
            'opening_days' => 'T2–CN',
        ]))->assertSessionHasErrors(['closing_time' => 'Giờ đóng cửa phải sau giờ mở cửa.']);

        $this->assertDatabaseMissing('users', ['email' => 'donmoi@vcraft.test']);
    }

    public function test_empty_selects_save_null(): void
    {
        $this->post(route('register.artisan.store'), $this->payload())
            ->assertRedirect(route('login'));

        $this->assertNull($this->savedOpeningHours());
    }

    // Chuỗi tự do gửi thẳng vào opening_hours bị ghi đè, không lọt vào CSDL
    public function test_raw_opening_hours_string_is_ignored(): void
    {
        $this->post(route('register.artisan.store'), $this->payload(['opening_hours' => 'abc']))
            ->assertRedirect(route('login'));

        $this->assertNull($this->savedOpeningHours());
    }
}
