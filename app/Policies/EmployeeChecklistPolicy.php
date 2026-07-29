<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\EmployeeChecklist;
use Illuminate\Auth\Access\HandlesAuthorization;

class EmployeeChecklistPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:EmployeeChecklist');
    }

    public function view(AuthUser $authUser, EmployeeChecklist $employeeChecklist): bool
    {
        return $authUser->can('View:EmployeeChecklist');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:EmployeeChecklist');
    }

    public function update(AuthUser $authUser, EmployeeChecklist $employeeChecklist): bool
    {
        return $authUser->can('Update:EmployeeChecklist');
    }

    public function delete(AuthUser $authUser, EmployeeChecklist $employeeChecklist): bool
    {
        return $authUser->can('Delete:EmployeeChecklist');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:EmployeeChecklist');
    }

    public function restore(AuthUser $authUser, EmployeeChecklist $employeeChecklist): bool
    {
        return $authUser->can('Restore:EmployeeChecklist');
    }

    public function forceDelete(AuthUser $authUser, EmployeeChecklist $employeeChecklist): bool
    {
        return $authUser->can('ForceDelete:EmployeeChecklist');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:EmployeeChecklist');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:EmployeeChecklist');
    }

    public function replicate(AuthUser $authUser, EmployeeChecklist $employeeChecklist): bool
    {
        return $authUser->can('Replicate:EmployeeChecklist');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:EmployeeChecklist');
    }

}