<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 150);
            $table->string('category', 80);
            $table->string('location', 120);
            $table->string('manufacturer', 100)->nullable();
            $table->string('model_number', 80)->nullable();
            $table->string('serial_number', 80)->nullable();
            $table->date('installation_date')->nullable();
            $table->unsignedInteger('operating_hours')->default(0);
            $table->string('status', 30)->default('operational'); // operational, maintenance, overhaul, breakdown, standby
            $table->string('criticality', 20)->default('medium'); // low, medium, high, critical
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('machine_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->string('specification', 200)->nullable();
            $table->string('condition', 30)->default('good'); // good, warning, critical, replaced
            $table->date('last_inspected_at')->nullable();
            $table->unsignedInteger('lifespan_hours')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('spareparts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->string('category', 80);
            $table->string('unit', 30)->default('pcs');
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(5);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->string('location_rack', 60)->nullable();
            $table->string('supplier', 120)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spareparts');
        Schema::dropIfExists('machine_components');
        Schema::dropIfExists('machines');
    }
};
