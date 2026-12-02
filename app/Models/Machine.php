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
            'operational' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'maintenance' => 'bg-amber-100 text-amber-800 border-amber-200',
            'overhaul' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'breakdown' => 'bg-rose-100 text-rose-800 border-rose-200',
            'standby' => 'bg-slate-100 text-slate-700 border-slate-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function criticalityBadgeClass(): string
    {
        return match ($this->criticality) {
            'critical' => 'bg-rose-100 text-rose-700',
            'high' => 'bg-orange-100 text-orange-700',
            'medium' => 'bg-sky-100 text-sky-700',
            default => 'bg-slate-100 text-slate-600',
        };
    }
}
