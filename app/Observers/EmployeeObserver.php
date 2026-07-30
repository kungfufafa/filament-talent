<?php

namespace App\Observers;

use App\Jobs\BroadcastEmployeeChange;
use App\Models\Employee;

class EmployeeObserver
{
    /**
     * Handle the Employee "created" event.
     */
    public function created(Employee $employee): void
    {
        BroadcastEmployeeChange::dispatch($employee, 'created');
    }

    /**
     * Handle the Employee "updated" event.
     */
    public function updated(Employee $employee): void
    {
        BroadcastEmployeeChange::dispatch($employee, 'updated');
    }

    /**
     * Handle the Employee "deleted" event.
     */
    public function deleted(Employee $employee): void
    {
        BroadcastEmployeeChange::dispatch($employee, 'deleted');
    }

    /**
     * Handle the Employee "restored" event.
     */
    public function restored(Employee $employee): void
    {
        //
    }

    /**
     * Handle the Employee "force deleted" event.
     */
    public function forceDeleted(Employee $employee): void
    {
        BroadcastEmployeeChange::dispatch($employee, 'deleted');
    }
}
