<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_MANAJER = 'manajer';
    public const ROLE_TEKNISI = 'teknisi';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'employee_code',
        'specialization',
        'phone',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isManajer(): bool
    {
        return $this->role === self::ROLE_MANAJER;
    }

    public function isTeknisi(): bool
    {
        return $this->role === self::ROLE_TEKNISI;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Admin / Planner Maintenance',
            self::ROLE_MANAJER => 'Manajer Operasional',
            self::ROLE_TEKNISI => 'Teknisi / Mekanik',
            default => ucfirst($this->role),
        };
    }

    public function homeRoute(): string
    {
        return match ($this->role) {
            self::ROLE_TEKNISI => 'technician.work-orders.index',
            default => 'dashboard',
        };
    }

    public function assignedWorkOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'assigned_technician_id');
    }

    public function assignedSchedules(): HasMany
    {
        return $this->hasMany(PreventiveSchedule::class, 'assigned_technician_id');
    }

    public function overhaulProjects(): BelongsToMany
    {
        return $this->belongsToMany(OverhaulProject::class, 'overhaul_project_technicians')
            ->withPivot(['role_in_project', 'target_hours'])
            ->withTimestamps();
    }

    public function progressUpdates(): HasMany
    {
        return $this->hasMany(ProgressUpdate::class, 'user_id');
    }

    public function sparepartUsages(): HasMany
    {
        return $this->hasMany(SparepartUsage::class, 'recorded_by');
    }

    public function incidentalFindings(): HasMany
    {
        return $this->hasMany(IncidentalFinding::class, 'reported_by');
    }
}
