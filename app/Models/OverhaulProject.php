<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OverhaulProject extends Model
{
    protected $fillable = [
        'project_code',
        'title',
        'machine_id',
        'scope_description',
        'target_start_date',
        'target_end_date',
        'actual_start_date',
        'actual_end_date',
        'estimated_budget',
        'actual_cost',
        'progress_percent',
        'status',
        'priority',
        'created_by',
        'approved_by',
        'approved_at',
        'approval_notes',
    ];

    protected function casts(): array
    {
        return [
            'target_start_date' => 'date',
            'target_end_date' => 'date',
            'actual_start_date' => 'date',
            'actual_end_date' => 'date',
            'estimated_budget' => 'decimal:2',
            'actual_cost' => 'decimal:2',
            'progress_percent' => 'integer',
            'approved_at' => 'datetime',
        ];
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function technicians(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'overhaul_project_technicians')
            ->withPivot(['role_in_project', 'target_hours'])
            ->withTimestamps();
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function recalculateMetrics(): void
    {
        $workOrders = $this->workOrders()->get();
        if ($workOrders->isEmpty()) {
            return;
        }

        $avgProgress = (int) round($workOrders->avg('progress_percent'));
        $totalActualCost = (float) $workOrders->sum('total_cost');

        $this->progress_percent = $avgProgress;
        $this->actual_cost = $totalActualCost;

        if (! in_array($this->status, ['pending_approval', 'rejected'], true)) {
            $allClosed = $workOrders->every(fn (WorkOrder $wo) => $wo->status === 'closed');
            $anyWaiting = $workOrders->contains(fn (WorkOrder $wo) => $wo->status === 'waiting_verification');
            $anyInProgress = $workOrders->contains(fn (WorkOrder $wo) => in_array($wo->status, ['in_progress', 'waiting_verification', 'closed'], true));

            if ($allClosed) {
                $this->status = 'completed';
                $this->actual_end_date = $this->actual_end_date ?? now()->toDateString();
            } elseif ($anyWaiting && $avgProgress >= 100) {
                $this->status = 'waiting_verification';
            } elseif ($anyInProgress && $avgProgress > 0) {
                $this->status = 'in_progress';
                $this->actual_start_date = $this->actual_start_date ?? now()->toDateString();
            }
        }

        $this->save();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending_approval' => 'Menunggu Approval Manajer',
            'approved' => 'Disetujui (Siap Eksekusi)',
            'rejected' => 'Ditolak / Perlu Revisi',
            'in_progress' => 'Sedang Berjalan',
            'waiting_verification' => 'Menunggu Verifikasi Closing',
            'completed' => 'Selesai (Completed)',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending_approval' => 'bg-amber-100 text-amber-800 border-amber-200',
            'approved' => 'bg-sky-100 text-sky-800 border-sky-200',
            'rejected' => 'bg-rose-100 text-rose-800 border-rose-200',
            'in_progress' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'waiting_verification' => 'bg-purple-100 text-purple-800 border-purple-200',
            'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
