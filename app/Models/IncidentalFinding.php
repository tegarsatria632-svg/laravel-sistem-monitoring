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
            'critical' => 'status-badge--danger',
            'major' => 'status-badge--accent',
            'moderate' => 'status-badge--warn',
            default => 'status-badge--neutral',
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
