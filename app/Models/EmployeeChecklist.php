<?php

namespace App\Models;

use App\Enums\ChecklistType;
use Database\Factories\EmployeeChecklistFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeeChecklist extends Model
{
    /** @use HasFactory<EmployeeChecklistFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'employee_id',
        'checklist_template_id',
        'type',
        'event_date',
        'resign_status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ChecklistType::class,
            'event_date' => 'date',
        ];
    }

    /**
     * @return Attribute<float, never>
     */
    protected function progressPercent(): Attribute
    {
        return Attribute::get(function (): float {
            $total = $this->items()->count();

            if ($total === 0) {
                return 0.0;
            }

            $done = $this->items()->where('is_done', true)->count();

            return round(($done / $total) * 100, 1);
        });
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(ChecklistTemplate::class, 'checklist_template_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(EmployeeChecklistItem::class)->orderBy('sort_order');
    }
}
