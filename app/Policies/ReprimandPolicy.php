<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Reprimand;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReprimandPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Reprimand');
    }

    public function view(AuthUser $authUser, Reprimand $reprimand): bool
    {
        return $authUser->can('View:Reprimand');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Reprimand');
    }

    public function update(AuthUser $authUser, Reprimand $reprimand): bool
    {
        return $authUser->can('Update:Reprimand');
    }

    public function delete(AuthUser $authUser, Reprimand $reprimand): bool
    {
        return $authUser->can('Delete:Reprimand');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Reprimand');
    }

    public function restore(AuthUser $authUser, Reprimand $reprimand): bool
    {
        return $authUser->can('Restore:Reprimand');
    }

    public function forceDelete(AuthUser $authUser, Reprimand $reprimand): bool
    {
        return $authUser->can('ForceDelete:Reprimand');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Reprimand');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Reprimand');
    }

    public function replicate(AuthUser $authUser, Reprimand $reprimand): bool
    {
        return $authUser->can('Replicate:Reprimand');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Reprimand');
    }

}