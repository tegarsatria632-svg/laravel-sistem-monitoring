<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrderStage extends Model
{
    protected $fillable = [
        'work_order_id',
        'stage_order',
        'name',
        'status',
        'progress_percent',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'stage_order' => 'integer',
            'progress_percent' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function progressUpdates(): HasMany
    {
        return $this->hasMany(ProgressUpdate::class);
    }
}
