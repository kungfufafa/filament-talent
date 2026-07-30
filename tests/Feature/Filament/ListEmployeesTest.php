<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Employees\Pages\ListEmployees;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ListEmployeesTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_see_employees_in_table(): void
    {
        Permission::create(['name' => 'ViewAny:Employee']);
        
        $hr = User::factory()->create();
        $hr->syncPermissions(['ViewAny:Employee']);
        $employees = Employee::factory()->count(3)->create();

        $this->actingAs($hr);

        Livewire::test(ListEmployees::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords($employees);
    }

    public function test_employee_role_cannot_list_employees(): void
    {
        $user = User::factory()->create();
        Employee::factory()->create();

        $this->actingAs($user);

        Livewire::test(ListEmployees::class)
            ->assertForbidden();
    }
}
