<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PreventiveSchedule extends Model
{
    protected $fillable = [
        'schedule_code',
        'machine_id',
        'title',
        'description',
        'frequency',
        'interval_days',
        'next_due_date',
        'last_performed_date',
        'assigned_technician_id',
        'checklist_template',
        'estimated_duration_hours',
        'estimated_cost',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'next_due_date' => 'date',
            'last_performed_date' => 'date',
            'checklist_template' => 'array',
            'estimated_duration_hours' => 'decimal:2',
            'estimated_cost' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function assignedTechnician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_technician_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function frequencyLabel(): string
    {
        return match ($this->frequency) {
            'weekly' => 'Mingguan (7 Hari)',
            'biweekly' => '2 Mingguan (14 Hari)',
            'monthly' => 'Bulanan (30 Hari)',
            'quarterly' => 'Triwulanan (90 Hari)',
            'semiannual' => 'Semesteran (180 Hari)',
            'annual' => 'Tahunan (365 Hari)',
            default => ucfirst($this->frequency),
        };
    }

    public static function intervalFromFrequency(string $frequency): int
    {
        return match ($frequency) {
            'weekly' => 7,
            'biweekly' => 14,
            'monthly' => 30,
            'quarterly' => 90,
            'semiannual' => 180,
            'annual' => 365,
            default => 30,
        };
    }

    public function isOverdue(): bool
    {
        return $this->is_active && $this->next_due_date && $this->next_due_date->isPast();
    }
}
