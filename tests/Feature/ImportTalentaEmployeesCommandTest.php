<?php

namespace Tests\Feature;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportTalentaEmployeesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_imports_employees_from_talenta_json(): void
    {
        $path = base_path('tests/Fixtures/talenta-employees-sample.json');

        $this->artisan('employees:import-talenta', ['path' => $path])
            ->assertSuccessful();

        $this->assertSame(3, Employee::query()->count());
        $this->assertDatabaseHas('employees', [
            'employee_code' => '2024.08.15.03',
            'first_name' => 'AAN',
        ]);
        $this->assertDatabaseHas('companies', [
            'name' => 'PT Media Selular Indonesia',
        ]);
    }

    public function test_dry_run_does_not_persist_employees(): void
    {
        $path = base_path('tests/Fixtures/talenta-employees-sample.json');

        $this->artisan('employees:import-talenta', [
            'path' => $path,
            '--dry-run' => true,
        ])->assertSuccessful();

        $this->assertSame(0, Employee::query()->count());
        $this->assertDatabaseMissing('companies', [
            'name' => 'PT Media Selular Indonesia',
        ]);
    }
}
