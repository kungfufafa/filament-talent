<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Employees\Pages\ListEmployees;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ListEmployeesTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_see_employees_in_table(): void
    {
        $hr = User::factory()->hr()->create();
        $employees = Employee::factory()->count(3)->create();

        $this->actingAs($hr);

        Livewire::test(ListEmployees::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords($employees);
    }

    public function test_employee_role_cannot_list_employees(): void
    {
        $user = User::factory()->employeeRole()->create();
        Employee::factory()->create();

        $this->actingAs($user);

        Livewire::test(ListEmployees::class)
            ->assertForbidden();
    }
}
