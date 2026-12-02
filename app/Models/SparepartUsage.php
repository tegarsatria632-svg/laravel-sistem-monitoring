<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SparepartUsage extends Model
{
    protected $fillable = [
        'work_order_id',
        'sparepart_id',
        'recorded_by',
        'quantity',
        'unit_price',
        'additional_cost',
        'subtotal',
        'usage_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'additional_cost' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'usage_date' => 'date',
        ];
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function sparepart(): BelongsTo
    {
        return $this->belongsTo(Sparepart::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
