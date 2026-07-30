<?php

namespace Tests\Feature;

use App\Enums\ChecklistType;
use App\Enums\ContractStatus;
use App\Enums\ReprimandType;
use App\Models\ChecklistTemplate;
use App\Models\ChecklistTemplateItem;
use App\Models\Employee;
use App\Models\EmploymentContract;
use App\Models\Reprimand;
use App\Models\User;
use App\Services\StartEmployeeChecklist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class LifecycleModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_starting_checklist_copies_template_items(): void
    {
        Permission::create(['name' => 'Update:EmployeeChecklist']);

        $template = ChecklistTemplate::factory()->create([
            'type' => ChecklistType::In,
            'name' => 'Default IN',
        ]);

        ChecklistTemplateItem::factory()->for($template, 'template')->create([
            'label' => 'CV',
            'section' => 'RECRUITMENT',
            'sort_order' => 1,
        ]);
        ChecklistTemplateItem::factory()->for($template, 'template')->create([
            'label' => 'SPK PKWT',
            'section' => 'PERSONALIA',
            'sort_order' => 2,
        ]);

        $employee = Employee::factory()->create();
        $checklist = app(StartEmployeeChecklist::class)->handle($employee, ChecklistType::In, $template);

        $this->assertSame(ChecklistType::In, $checklist->type);
        $this->assertCount(2, $checklist->items);
        $this->assertSame(0.0, $checklist->progress_percent);

        $item = $checklist->items->first();
        $hr = User::factory()->create();
        $hr->syncPermissions(['Update:EmployeeChecklist']);
        $item->markDone($hr);

        $this->assertTrue($item->fresh()->is_done);
        $this->assertSame(50.0, $checklist->fresh()->progress_percent);
    }

    public function test_contracts_and_reprimands_belong_to_employee(): void
    {
        $employee = Employee::factory()->create();

        $contract = EmploymentContract::factory()->for($employee)->create([
            'status' => ContractStatus::Pending,
        ]);
        $reprimand = Reprimand::factory()->for($employee)->create([
            'type' => ReprimandType::Sp1,
        ]);

        $this->assertTrue($contract->employee->is($employee));
        $this->assertTrue($reprimand->employee->is($employee));
        $this->assertCount(1, $employee->contracts);
        $this->assertCount(1, $employee->reprimands);
    }
}
