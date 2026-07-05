<?php

namespace App\Policies;

use App\Models\BloodBank;
use App\Models\User;

class BloodBankPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'blood_bank_staff', 'monitoring_user'], true);
    }

    public function view(User $user, BloodBank $bloodBank): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'blood_bank_staff'], true);
    }

    public function update(User $user, BloodBank $bloodBank): bool
    {
        return in_array($user->role, ['admin', 'blood_bank_staff'], true);
    }

    public function delete(User $user, BloodBank $bloodBank): bool
    {
        return $user->role === 'admin';
    }
}
