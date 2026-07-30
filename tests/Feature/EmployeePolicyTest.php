<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use App\Policies\EmployeePolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class EmployeePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_manage_employees_while_bod_is_read_only(): void
    {
        Permission::create(['name' => 'Create:Employee']);
        Permission::create(['name' => 'Update:Employee']);
        Permission::create(['name' => 'ViewAny:Employee']);
        Permission::create(['name' => 'View:Employee']);

        $policy = new EmployeePolicy;
        
        $hr = User::factory()->create();
        $hr->syncPermissions(['Create:Employee', 'Update:Employee', 'ViewAny:Employee', 'View:Employee']);
        
        $bod = User::factory()->create();
        $bod->syncPermissions(['ViewAny:Employee', 'View:Employee']);
        
        $supervisor = User::factory()->create();
        $supervisor->syncPermissions(['ViewAny:Employee', 'View:Employee']);
        
        $employeeUser = User::factory()->create();
        
        $employee = Employee::factory()->create();

        $this->assertTrue($policy->create($hr));
        $this->assertTrue($policy->update($hr, $employee));
        $this->assertTrue($policy->viewAny($bod));
        $this->assertFalse($policy->create($bod));
        $this->assertTrue($policy->view($supervisor, $employee));
        $this->assertFalse($policy->update($supervisor, $employee));
        $this->assertFalse($policy->viewAny($employeeUser));
    }
}
