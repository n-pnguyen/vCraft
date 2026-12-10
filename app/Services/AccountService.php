<?php

namespace App\Services;

use App\Models\User;

class AccountService
{
    public function update(User $user, array $data): void
    {
        $user->update($data);
    }
}
