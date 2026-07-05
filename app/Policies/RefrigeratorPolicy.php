<?php

namespace App\Policies;

use App\Models\Refrigerator;
use App\Models\User;

class RefrigeratorPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'blood_bank_staff', 'monitoring_user'], true);
    }

    public function view(User $user, Refrigerator $refrigerator): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'blood_bank_staff'], true);
    }

    public function update(User $user, Refrigerator $refrigerator): bool
    {
        return in_array($user->role, ['admin', 'blood_bank_staff'], true);
    }

    public function delete(User $user, Refrigerator $refrigerator): bool
    {
        return $user->role === 'admin';
    }
}
