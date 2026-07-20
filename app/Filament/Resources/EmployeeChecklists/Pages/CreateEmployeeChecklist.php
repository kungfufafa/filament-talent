<?php

namespace App\Filament\Resources\EmployeeChecklists\Pages;

use App\Enums\ChecklistType;
use App\Filament\Resources\EmployeeChecklists\EmployeeChecklistResource;
use App\Models\ChecklistTemplate;
use App\Models\Employee;
use App\Models\EmployeeChecklist;
use App\Services\StartEmployeeChecklist;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class CreateEmployeeChecklist extends CreateRecord
{
    protected static string $resource = EmployeeChecklistResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $employee = Employee::query()->findOrFail($data['employee_id']);
        $type = $data['type'] instanceof ChecklistType
            ? $data['type']
            : ChecklistType::from($data['type']);

        $template = null;

        if (! empty($data['checklist_template_id'])) {
            $template = ChecklistTemplate::query()->findOrFail($data['checklist_template_id']);
        }

        /** @var EmployeeChecklist $checklist */
        $checklist = app(StartEmployeeChecklist::class)->handle(
            employee: $employee,
            type: $type,
            template: $template,
            eventDate: isset($data['event_date']) ? Carbon::parse($data['event_date']) : null,
            resignStatus: $data['resign_status'] ?? null,
        );

        return $checklist;
    }
}
