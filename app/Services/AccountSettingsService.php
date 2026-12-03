<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AccountSettingsService
{
    public function update(User $user, array $data): void
    {
        $user->update($data);
    }
    // GT 8.2.4: băm mật khẩu trước khi lưu.
    public function updatePassword(User $user, string $password): void
    {
        $user->forceFill(['password' => Hash::make($password)])->save();
    }
}
