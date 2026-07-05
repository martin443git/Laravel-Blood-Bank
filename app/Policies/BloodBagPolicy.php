<?php

namespace App\Policies;

use App\Models\BloodBag;
use App\Models\User;

class BloodBagPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'blood_bank_staff', 'monitoring_user'], true);
    }

    public function view(User $user, BloodBag $bloodBag): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'blood_bank_staff'], true);
    }

    public function update(User $user, BloodBag $bloodBag): bool
    {
        return in_array($user->role, ['admin', 'blood_bank_staff'], true);
    }

    public function delete(User $user, BloodBag $bloodBag): bool
    {
        return $user->role === 'admin';
    }
}
