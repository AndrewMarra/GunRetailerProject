<?php

namespace App\Modules\Accounts\Policies;

use App\Models\User;
use App\Modules\Accounts\Models\CustomerProfile;

class CustomerProfilePolicy
{
    public function view(User $user, CustomerProfile $profile): bool
    {
        return $user->id === $profile->user_id || $user->is_admin;
    }

    public function update(User $user, CustomerProfile $profile): bool
    {
        return $user->id === $profile->user_id;
    }
}
