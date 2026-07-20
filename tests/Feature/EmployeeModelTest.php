<?php

namespace Tests\Feature;

use App\Enums\EmployeeStatus;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_full_name_and_relationships(): void
    {
        $employee = Employee::factory()->create([
            'first_name' => 'AAN',
            'last_name' => 'FEBRIAN PRATAMA',
            'status' => EmployeeStatus::Active,
        ]);

        $this->assertSame('AAN FEBRIAN PRATAMA', $employee->full_name);
        $this->assertNotNull($employee->company);
        $this->assertSame(EmployeeStatus::Active, $employee->status);
    }
}
