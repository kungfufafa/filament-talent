<?php

namespace App\Services;

use App\Enums\ChecklistType;
use App\Models\ChecklistTemplate;
use App\Models\Employee;
use App\Models\EmployeeChecklist;
use Illuminate\Support\Carbon;

class StartEmployeeChecklist
{
    public function handle(
        Employee $employee,
        ChecklistType $type,
        ?ChecklistTemplate $template = null,
        ?Carbon $eventDate = null,
        ?string $resignStatus = null,
    ): EmployeeChecklist {
        $template ??= ChecklistTemplate::query()
            ->where('type', $type)
            ->where('is_active', true)
            ->where(function ($query) use ($employee): void {
                $query->whereNull('company_id')
                    ->orWhere('company_id', $employee->company_id);
            })
            ->orderByRaw('case when company_id is null then 1 else 0 end')
            ->with('items')
            ->firstOrFail();

        $template->loadMissing('items');

        $checklist = EmployeeChecklist::query()->create([
            'employee_id' => $employee->id,
            'checklist_template_id' => $template->id,
            'type' => $type,
            'event_date' => $eventDate,
            'resign_status' => $resignStatus,
        ]);

        foreach ($template->items as $item) {
            $checklist->items()->create([
                'label' => $item->label,
                'section' => $item->section,
                'sort_order' => $item->sort_order,
                'is_done' => false,
            ]);
        }

        return $checklist->load('items');
    }
}
