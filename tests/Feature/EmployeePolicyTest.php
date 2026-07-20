<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use App\Policies\EmployeePolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_manage_employees_while_bod_is_read_only(): void
    {
        $policy = new EmployeePolicy;
        $hr = User::factory()->hr()->create();
        $bod = User::factory()->bod()->create();
        $supervisor = User::factory()->supervisor()->create();
        $employeeUser = User::factory()->employeeRole()->create();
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
