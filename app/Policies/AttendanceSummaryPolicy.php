<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AttendanceSummary;
use Illuminate\Auth\Access\HandlesAuthorization;

class AttendanceSummaryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AttendanceSummary');
    }

    public function view(AuthUser $authUser, AttendanceSummary $attendanceSummary): bool
    {
        return $authUser->can('View:AttendanceSummary');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AttendanceSummary');
    }

    public function update(AuthUser $authUser, AttendanceSummary $attendanceSummary): bool
    {
        return $authUser->can('Update:AttendanceSummary');
    }

    public function delete(AuthUser $authUser, AttendanceSummary $attendanceSummary): bool
    {
        return $authUser->can('Delete:AttendanceSummary');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:AttendanceSummary');
    }

    public function restore(AuthUser $authUser, AttendanceSummary $attendanceSummary): bool
    {
        return $authUser->can('Restore:AttendanceSummary');
    }

    public function forceDelete(AuthUser $authUser, AttendanceSummary $attendanceSummary): bool
    {
        return $authUser->can('ForceDelete:AttendanceSummary');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:AttendanceSummary');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:AttendanceSummary');
    }

    public function replicate(AuthUser $authUser, AttendanceSummary $attendanceSummary): bool
    {
        return $authUser->can('Replicate:AttendanceSummary');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:AttendanceSummary');
    }

}