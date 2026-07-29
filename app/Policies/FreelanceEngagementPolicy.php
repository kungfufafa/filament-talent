<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FreelanceEngagement;
use Illuminate\Auth\Access\HandlesAuthorization;

class FreelanceEngagementPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FreelanceEngagement');
    }

    public function view(AuthUser $authUser, FreelanceEngagement $freelanceEngagement): bool
    {
        return $authUser->can('View:FreelanceEngagement');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FreelanceEngagement');
    }

    public function update(AuthUser $authUser, FreelanceEngagement $freelanceEngagement): bool
    {
        return $authUser->can('Update:FreelanceEngagement');
    }

    public function delete(AuthUser $authUser, FreelanceEngagement $freelanceEngagement): bool
    {
        return $authUser->can('Delete:FreelanceEngagement');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:FreelanceEngagement');
    }

    public function restore(AuthUser $authUser, FreelanceEngagement $freelanceEngagement): bool
    {
        return $authUser->can('Restore:FreelanceEngagement');
    }

    public function forceDelete(AuthUser $authUser, FreelanceEngagement $freelanceEngagement): bool
    {
        return $authUser->can('ForceDelete:FreelanceEngagement');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:FreelanceEngagement');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:FreelanceEngagement');
    }

    public function replicate(AuthUser $authUser, FreelanceEngagement $freelanceEngagement): bool
    {
        return $authUser->can('Replicate:FreelanceEngagement');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:FreelanceEngagement');
    }

}