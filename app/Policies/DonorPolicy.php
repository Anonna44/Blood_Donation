<?php

namespace App\Policies;

use App\Models\Donor;
use App\Models\User;

class DonorPolicy
{
    public function update(User $user, Donor $donor): bool
    {
        return $user->id === $donor->user_id || $user->isAdmin();
    }

    public function delete(User $user, Donor $donor): bool
    {
        return $user->id === $donor->user_id || $user->isAdmin();
    }

    public function toggle(User $user, Donor $donor): bool
    {
        return $user->id === $donor->user_id || $user->isAdmin();
    }
}