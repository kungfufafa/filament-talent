<?php

namespace App\Models;

use Database\Factories\EmployeeChecklistItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeChecklistItem extends Model
{
    /** @use HasFactory<EmployeeChecklistItemFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'employee_checklist_id',
        'label',
        'section',
        'sort_order',
        'is_done',
        'completed_at',
        'completed_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_done' => 'boolean',
            'completed_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public function checklist(): BelongsTo
    {
        return $this->belongsTo(EmployeeChecklist::class, 'employee_checklist_id');
    }

    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    protected static function booted(): void
    {
        static::saving(function (EmployeeChecklistItem $item): void {
            if ($item->is_done && $item->completed_at === null) {
                $item->completed_at = now();
                $item->completed_by ??= auth()->id();
            }

            if (! $item->is_done) {
                $item->completed_at = null;
                $item->completed_by = null;
            }
        });
    }

    public function markDone(?User $user = null): void
    {
        $this->update([
            'is_done' => true,
            'completed_at' => now(),
            'completed_by' => $user?->id,
        ]);
    }

    public function markUndone(): void
    {
        $this->update([
            'is_done' => false,
            'completed_at' => null,
            'completed_by' => null,
        ]);
    }
}
