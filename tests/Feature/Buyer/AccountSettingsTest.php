<?php

namespace Tests\Feature\Buyer;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_can_view_and_update_own_settings(): void
    {
        $buyer = User::factory()->create(['role' => User::ROLE_BUYER, 'status' => User::STATUS_ACTIVE]);
        $this->withoutVite()->actingAs($buyer)->get(route('buyer.settings.edit'))->assertOk()->assertSee('Cài đặt tài khoản');
        $this->put(route('buyer.settings.update'), ['name' => 'Tên mới', 'email' => 'moi@example.test', 'phone' => '0912345678'])->assertRedirect(route('buyer.settings.edit'));
        $this->assertDatabaseHas('users', ['id' => $buyer->id, 'name' => 'Tên mới', 'email' => 'moi@example.test']);
    }

    public function test_password_update_requires_current_password_and_confirmation(): void
    {
        $buyer = User::factory()->create(['role' => User::ROLE_BUYER, 'status' => User::STATUS_ACTIVE, 'password' => 'password']);
        $this->actingAs($buyer)->from(route('buyer.settings.edit'))->put(route('buyer.settings.password.update'), ['current_password' => 'sai', 'password' => 'newpassword', 'password_confirmation' => 'newpassword'])->assertSessionHasErrorsIn('passwordUpdate', 'current_password');
        $this->assertTrue(Hash::check('password', $buyer->fresh()->password));
        $this->put(route('buyer.settings.password.update'), ['current_password' => 'password', 'password' => 'newpassword', 'password_confirmation' => 'newpassword'])->assertRedirect(route('buyer.settings.edit'));
        $this->assertTrue(Hash::check('newpassword', $buyer->fresh()->password));
    }

    public function test_duplicate_email_and_non_buyer_access_are_rejected(): void
    {
        $other = User::factory()->create();
        $buyer = User::factory()->create(['role' => User::ROLE_BUYER, 'status' => User::STATUS_ACTIVE]);
        $this->actingAs($buyer)->from(route('buyer.settings.edit'))->put(route('buyer.settings.update'), ['name' => 'Tên', 'email' => $other->email])->assertSessionHasErrors('email');
        $artisan = User::factory()->create(['role' => User::ROLE_ARTISAN, 'status' => User::STATUS_ACTIVE]);
        $this->actingAs($artisan)->get(route('buyer.settings.edit'))->assertForbidden();
    }
}
