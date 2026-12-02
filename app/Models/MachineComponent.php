<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MachineComponent extends Model
{
    protected $fillable = [
        'machine_id',
        'code',
        'name',
        'specification',
        'condition',
        'last_inspected_at',
        'lifespan_hours',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'last_inspected_at' => 'date',
            'lifespan_hours' => 'integer',
        ];
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function incidentalFindings(): HasMany
    {
        return $this->hasMany(IncidentalFinding::class);
    }

    public function conditionLabel(): string
    {
        return match ($this->condition) {
            'good' => 'Baik',
            'warning' => 'Perlu Pantauan',
            'critical' => 'Kritis',
            'replaced' => 'Sudah Diganti',
            default => ucfirst($this->condition),
        };
    }

    public function conditionBadgeClass(): string
    {
        return match ($this->condition) {
            'good' => 'bg-emerald-100 text-emerald-700',
            'warning' => 'bg-amber-100 text-amber-700',
            'critical' => 'bg-rose-100 text-rose-700',
            'replaced' => 'bg-blue-100 text-blue-700',
            default => 'bg-slate-100 text-slate-700',
        };
    }
}
