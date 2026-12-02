<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Machine extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category',
        'location',
        'manufacturer',
        'model_number',
        'serial_number',
        'installation_date',
        'operating_hours',
        'status',
        'criticality',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'installation_date' => 'date',
            'operating_hours' => 'integer',
        ];
    }

    public function components(): HasMany
    {
        return $this->hasMany(MachineComponent::class);
    }

    public function preventiveSchedules(): HasMany
    {
        return $this->hasMany(PreventiveSchedule::class);
    }

    public function overhaulProjects(): HasMany
    {
        return $this->hasMany(OverhaulProject::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'operational' => 'Operasional',
            'maintenance' => 'Maintenance',
            'overhaul' => 'Overhaul',
            'breakdown' => 'Breakdown',
            'standby' => 'Standby',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'operational' => 'status-badge--ok',
            'maintenance' => 'status-badge--warn',
            'overhaul' => 'status-badge--accent',
            'breakdown' => 'status-badge--danger',
            'standby' => 'status-badge--neutral',
            default => 'status-badge--neutral',
        };
    }

    public function criticalityBadgeClass(): string
    {
        return match ($this->criticality) {
            'critical' => 'status-badge--danger',
            'high' => 'status-badge--accent',
            'medium' => 'status-badge--warn',
            default => 'status-badge--neutral',
        };
    }
}
