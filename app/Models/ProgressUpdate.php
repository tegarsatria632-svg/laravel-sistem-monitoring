<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgressUpdate extends Model
{
    protected $fillable = [
        'work_order_id',
        'work_order_stage_id',
        'user_id',
        'stage_name',
        'progress_percent',
        'notes',
        'evidence_photo_path',
        'checklist_results',
        'logged_at',
    ];

    protected function casts(): array
    {
        return [
            'progress_percent' => 'integer',
            'checklist_results' => 'array',
            'logged_at' => 'datetime',
        ];
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(WorkOrderStage::class, 'work_order_stage_id');
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function incidentalFindings(): HasMany
    {
        return $this->hasMany(IncidentalFinding::class);
    }
}
