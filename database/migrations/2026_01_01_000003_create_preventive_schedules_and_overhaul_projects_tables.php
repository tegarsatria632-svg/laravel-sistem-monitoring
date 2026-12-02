<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preventive_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('schedule_code', 40)->unique();
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->string('title', 180);
            $table->text('description')->nullable();
            $table->string('frequency', 30)->default('monthly'); // weekly, biweekly, monthly, quarterly, semiannual, annual
            $table->unsignedSmallInteger('interval_days')->default(30);
            $table->date('next_due_date');
            $table->date('last_performed_date')->nullable();
            $table->foreignId('assigned_technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('checklist_template')->nullable();
            $table->decimal('estimated_duration_hours', 6, 2)->default(2.00);
            $table->decimal('estimated_cost', 15, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('overhaul_projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_code', 40)->unique();
            $table->string('title', 180);
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->text('scope_description');
            $table->date('target_start_date');
            $table->date('target_end_date');
            $table->date('actual_start_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->decimal('estimated_budget', 15, 2)->default(0);
            $table->decimal('actual_cost', 15, 2)->default(0);
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->string('status', 30)->default('pending_approval'); // pending_approval, approved, rejected, in_progress, waiting_verification, completed
            $table->string('priority', 20)->default('high'); // normal, high, critical
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('overhaul_project_technicians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('overhaul_project_id')->constrained('overhaul_projects')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role_in_project', 100)->default('Teknisi Pelaksana');
            $table->decimal('target_hours', 6, 2)->default(16.00);
            $table->timestamps();

            $table->unique(['overhaul_project_id', 'user_id'], 'ovh_proj_tech_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('overhaul_project_technicians');
        Schema::dropIfExists('overhaul_projects');
        Schema::dropIfExists('preventive_schedules');
    }
};
