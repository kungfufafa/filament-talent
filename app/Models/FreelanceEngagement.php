<?php

namespace App\Models;

use Database\Factories\FreelanceEngagementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FreelanceEngagement extends Model
{
    /** @use HasFactory<FreelanceEngagementFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'company_id',
        'placement',
        'engagement_type',
        'contract_start',
        'contract_end',
        'esign_sent',
        'stamp_duty_cost',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'contract_start' => 'date',
            'contract_end' => 'date',
            'esign_sent' => 'boolean',
            'stamp_duty_cost' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
