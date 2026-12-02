<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentalFinding extends Model
{
    protected $fillable = [
        'progress_update_id',
        'work_order_id',
        'machine_component_id',
        'reported_by',
        'title',
        'severity',
        'description',
        'recommended_action',
        'estimated_additional_cost',
        'photo_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'estimated_additional_cost' => 'decimal:2',
        ];
    }

    public function progressUpdate(): BelongsTo
    {
        return $this->belongsTo(ProgressUpdate::class);
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(MachineComponent::class, 'machine_component_id');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function severityBadgeClass(): string
    {
        return match ($this->severity) {
            'critical' => 'bg-rose-100 text-rose-800 border-rose-200',
            'major' => 'bg-orange-100 text-orange-800 border-orange-200',
            'moderate' => 'bg-amber-100 text-amber-800 border-amber-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function severityLabel(): string
    {
        return match ($this->severity) {
            'critical' => 'Kritis',
            'major' => 'Berat (Major)',
            'moderate' => 'Sedang (Moderate)',
            'minor' => 'Ringan (Minor)',
            default => ucfirst($this->severity),
        };
    }
}
