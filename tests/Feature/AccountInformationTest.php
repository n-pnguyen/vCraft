<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_roles_can_update_only_their_name_and_phone(): void
    {
        foreach ([User::ROLE_ADMIN, User::ROLE_ARTISAN, User::ROLE_BUYER] as $role) {
            $user = User::factory()->create(['role' => $role, 'status' => User::STATUS_ACTIVE]);
            $this->withoutVite()->actingAs($user)->get(route('account.edit'))->assertOk()->assertSee($user->email);
            $this->put(route('account.update'), ['name' => 'Tên đã sửa', 'phone' => '0912345678', 'role' => 'admin', 'email' => 'other@example.test'])->assertRedirect(route('account.edit'));
            $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Tên đã sửa', 'phone' => '0912345678', 'role' => $role, 'email' => $user->email]);
        }
    }

    public function test_invalid_phone_and_guest_access_are_rejected(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_BUYER, 'status' => User::STATUS_ACTIVE]);
        $this->actingAs($user)->from(route('account.edit'))->put(route('account.update'), ['name' => 'Tên', 'phone' => 'abc'])->assertSessionHasErrors('phone');
        auth()->logout();
        $this->get(route('account.edit'))->assertRedirect(route('login'));
        $this->put(route('account.update'), ['name' => 'Tên'])->assertRedirect(route('login'));
    }

    public function test_user_can_change_password_and_log_in_with_the_new_password(): void
    {
        $user = User::factory()->create([
            'email' => 'buyer-password@example.test',
            'password' => 'old-password',
            'role' => User::ROLE_BUYER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->withoutVite()->actingAs($user)
            ->get(route('account.edit'))
            ->assertOk()
            ->assertSee('Đổi mật khẩu');

        $this->put(route('account.password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect(route('account.edit'));

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
        auth()->logout();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'new-password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_password_change_requires_current_password_and_matching_confirmation(): void
    {
        $user = User::factory()->create([
            'password' => 'old-password',
            'role' => User::ROLE_BUYER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($user)->from(route('account.edit'))
            ->put(route('account.password.update'), [
                'current_password' => 'wrong-password',
                'password' => 'new-password',
                'password_confirmation' => 'different-password',
            ])
            ->assertSessionHasErrors(['current_password', 'password']);

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }
}
