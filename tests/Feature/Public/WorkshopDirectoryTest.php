<?php

namespace Tests\Feature\Public;

use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkshopDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_only_approved_active_workshops_and_can_open_showroom(): void
    {
        $visible = $this->workshop('visible', 'active', true);
        $pending = $this->workshop('pending', 'pending', false);
        $locked = $this->workshop('locked', 'locked', true);

        $this->withoutVite()->get(route('workshops.index'))
            ->assertOk()->assertSee($visible->name)->assertDontSee($pending->name)->assertDontSee($locked->name);
        $this->get(route('workshops.show', $visible->slug))->assertOk()->assertSee($visible->family_history);
        $this->get(route('workshops.show', $pending->slug))->assertNotFound();
        $this->get(route('workshops.show', $locked->slug))->assertNotFound();
    }

    public function test_directory_paginates_24_and_escapes_workshop_name(): void
    {
        for ($i = 1; $i <= 25; $i++) $this->workshop(sprintf('workshop-%02d', $i), 'active', true);
        $this->withoutVite()->get(route('workshops.index'))
            ->assertOk()->assertSee('Trang 1 / 2')->assertSee('workshop-01')->assertDontSee('workshop-25');
        $this->get(route('workshops.index', ['page' => 2]))->assertOk()->assertSee('workshop-25');

        $workshop = Workshop::where('slug', 'workshop-01')->firstOrFail();
        $workshop->update(['name' => '<script>alert(1)</script>']);
        $this->get(route('workshops.show', $workshop->slug))->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_map_links_to_showroom_and_first_image_is_selected(): void
    {
        $workshop = $this->workshop('map-workshop', 'active', true);
        foreach ([2, 1] as $order) {
            $workshop->images()->create([
                'path_thumb' => "test/thumb-{$order}.jpg", 'path_medium' => "test/medium-{$order}.jpg",
                'path_large' => "test/large-{$order}.jpg", 'width' => 800, 'height' => 600,
                'size_kb' => 10, 'alt' => 'Ảnh xưởng', 'sort_order' => $order,
            ]);
        }
        $this->getJson(route('api.v1.workshops.map'))->assertOk()
            ->assertJsonPath('data.0.url', route('workshops.show', $workshop->slug))
            ->assertJsonPath('data.0.thumb', Storage::disk('public')->url('test/thumb-1.jpg'));
        $this->withoutVite()->get(route('workshops.index'))->assertOk()
            ->assertSee('/storage/test/thumb-1.jpg')->assertDontSee('/storage/test/thumb-2.jpg')
            ->assertDontSee('/storage/test/medium-1.jpg')->assertDontSee('/storage/test/large-1.jpg');
    }

    private function workshop(string $slug, string $status, bool $approved): Workshop
    {
        $user = User::factory()->create(['role' => User::ROLE_ARTISAN, 'status' => $status]);
        return Workshop::create([
            'user_id' => $user->id, 'name' => $slug, 'slug' => $slug, 'owner_name' => 'Chủ hộ',
            'style' => 'traditional', 'short_intro' => 'Giới thiệu xưởng', 'family_history' => 'Câu chuyện xưởng',
            'address' => 'Bát Tràng', 'latitude' => 20.9765, 'longitude' => 105.9139,
            'is_open_for_visit' => true, 'approved_at' => $approved ? now() : null,
        ]);
    }
}
