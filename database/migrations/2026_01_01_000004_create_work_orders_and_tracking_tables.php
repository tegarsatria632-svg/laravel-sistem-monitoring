<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('wo_number', 40)->unique();
            $table->string('title', 180);
            $table->string('type', 30)->default('preventive'); // preventive, overhaul, corrective
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->foreignId('overhaul_project_id')->nullable()->constrained('overhaul_projects')->cascadeOnDelete();
            $table->foreignId('preventive_schedule_id')->nullable()->constrained('preventive_schedules')->nullOnDelete();
            $table->foreignId('assigned_technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('priority', 20)->default('medium'); // low, medium, high, critical
            $table->text('description')->nullable();
            $table->json('checklist_template')->nullable();
            $table->date('target_start_date');
            $table->date('target_end_date');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->string('status', 30)->default('scheduled'); // pending_approval, scheduled, in_progress, waiting_verification, closed, rejected
            $table->decimal('estimated_cost', 15, 2)->default(0);
            $table->decimal('labor_cost', 15, 2)->default(0);
            $table->decimal('sparepart_cost', 15, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('verification_status', 30)->nullable(); // approved, revision_needed
            $table->text('verification_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('work_order_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained('work_orders')->cascadeOnDelete();
            $table->unsignedSmallInteger('stage_order')->default(1);
            $table->string('name', 150);
            $table->string('status', 30)->default('pending'); // pending, in_progress, completed
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('progress_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained('work_orders')->cascadeOnDelete();
            $table->foreignId('work_order_stage_id')->nullable()->constrained('work_order_stages')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('stage_name', 150);
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->text('notes');
            $table->string('evidence_photo_path', 255);
            $table->json('checklist_results');
            $table->timestamp('logged_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('incidental_findings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('progress_update_id')->nullable()->constrained('progress_updates')->cascadeOnDelete();
            $table->foreignId('work_order_id')->constrained('work_orders')->cascadeOnDelete();
            $table->foreignId('machine_component_id')->nullable()->constrained('machine_components')->nullOnDelete();
            $table->foreignId('reported_by')->constrained('users')->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('severity', 20)->default('moderate'); // minor, moderate, major, critical
            $table->text('description');
            $table->text('recommended_action')->nullable();
            $table->decimal('estimated_additional_cost', 15, 2)->default(0);
            $table->string('photo_path', 255)->nullable();
            $table->string('status', 30)->default('reported'); // reported, acknowledged, resolved
            $table->timestamps();
        });

        Schema::create('sparepart_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained('work_orders')->cascadeOnDelete();
            $table->foreignId('sparepart_id')->constrained('spareparts')->cascadeOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('additional_cost', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2);
            $table->date('usage_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sparepart_usages');
        Schema::dropIfExists('incidental_findings');
        Schema::dropIfExists('progress_updates');
        Schema::dropIfExists('work_order_stages');
        Schema::dropIfExists('work_orders');
    }
};
