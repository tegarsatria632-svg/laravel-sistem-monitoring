<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    protected $fillable = [
        'wo_number',
        'title',
        'type',
        'machine_id',
        'overhaul_project_id',
        'preventive_schedule_id',
        'assigned_technician_id',
        'priority',
        'description',
        'checklist_template',
        'target_start_date',
        'target_end_date',
        'started_at',
        'completed_at',
        'progress_percent',
        'status',
        'estimated_cost',
        'labor_cost',
        'sparepart_cost',
        'total_cost',
        'created_by',
        'verified_by',
        'verified_at',
        'verification_status',
        'verification_notes',
    ];

    protected function casts(): array
    {
        return [
            'checklist_template' => 'array',
            'target_start_date' => 'date',
            'target_end_date' => 'date',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'verified_at' => 'datetime',
            'progress_percent' => 'integer',
            'estimated_cost' => 'decimal:2',
            'labor_cost' => 'decimal:2',
            'sparepart_cost' => 'decimal:2',
            'total_cost' => 'decimal:2',
        ];
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function overhaulProject(): BelongsTo
    {
        return $this->belongsTo(OverhaulProject::class);
    }

    public function preventiveSchedule(): BelongsTo
    {
        return $this->belongsTo(PreventiveSchedule::class);
    }

    public function assignedTechnician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_technician_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function stages(): HasMany
    {
        return $this->hasMany(WorkOrderStage::class)->orderBy('stage_order');
    }

    public function progressUpdates(): HasMany
    {
        return $this->hasMany(ProgressUpdate::class)->latest('logged_at');
    }

    public function incidentalFindings(): HasMany
    {
        return $this->hasMany(IncidentalFinding::class)->latest();
    }

    public function sparepartUsages(): HasMany
    {
        return $this->hasMany(SparepartUsage::class)->latest('usage_date');
    }

    public function recalculateCosts(): void
    {
        $sparepartSum = (float) $this->sparepartUsages()->sum('subtotal');
        $this->sparepart_cost = $sparepartSum;
        $this->total_cost = $sparepartSum + (float) $this->labor_cost;
        $this->save();

        if ($this->overhaulProject) {
            $this->overhaulProject->recalculateMetrics();
        }
    }

    public function recalculateProgressFromStages(): void
    {
        $stages = $this->stages()->get();
        if ($stages->isNotEmpty()) {
            $this->progress_percent = (int) round($stages->avg('progress_percent'));
            $this->save();
        }

        if ($this->overhaulProject) {
            $this->overhaulProject->recalculateMetrics();
        }
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'preventive' => 'Preventive Maintenance',
            'overhaul' => 'Proyek Overhaul',
            'corrective' => 'Corrective / Insidental',
            default => ucfirst($this->type),
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending_approval' => 'Menunggu Approval',
            'scheduled' => 'Terjadwal',
            'in_progress' => 'Sedang Dikerjakan',
            'waiting_verification' => 'Menunggu Verifikasi (Closing)',
            'closed' => 'Selesai (Closed)',
            'rejected' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending_approval' => 'status-badge--warn',
            'scheduled' => 'status-badge--neutral',
            'in_progress' => 'status-badge--accent',
            'waiting_verification' => 'status-badge--warn',
            'closed' => 'status-badge--ok',
            'rejected' => 'status-badge--danger',
            default => 'status-badge--neutral',
        };
    }

    public function priorityBadgeClass(): string
    {
        return match ($this->priority) {
            'critical' => 'status-badge--danger',
            'high' => 'status-badge--accent',
            'medium' => 'status-badge--warn',
            default => 'status-badge--neutral',
        };
    }

    public static function defaultOverhaulStages(): array
    {
        return [
            'Persiapan Area, LOTO & Isolasi Energi',
            'Pembongkaran (Disassembly) Unit Mesin',
            'Inspeksi Komponen, NDT & Penggantian Sparepart',
            'Perakitan Ulang (Reassembly) & Laser Alignment',
            'Uji Coba (Commissioning), Kalibrasi & Handover',
        ];
    }

    public static function defaultPreventiveStages(): array
    {
        return [
            'Persiapan Safety & Pemeriksaan Visual',
            'Eksekusi Maintenance, Pelumasan & Pembersihan',
            'Pengukuran Parameter & Pengujian Operasi',
        ];
    }
}
