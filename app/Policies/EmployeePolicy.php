<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::Hr, UserRole::Supervisor, UserRole::Bod], true);
    }

    public function view(User $user, Employee $employee): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::Hr;
    }

    public function update(User $user, Employee $employee): bool
    {
        return $user->role === UserRole::Hr;
    }

    public function delete(User $user, Employee $employee): bool
    {
        return $user->role === UserRole::Hr;
    }

    public function restore(User $user, Employee $employee): bool
    {
        return $user->role === UserRole::Hr;
    }

    public function forceDelete(User $user, Employee $employee): bool
    {
        return $user->role === UserRole::Hr;
    }
}
