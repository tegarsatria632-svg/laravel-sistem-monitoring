<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('teknisi')->after('email'); // admin, manajer, teknisi
            $table->string('employee_code', 30)->nullable()->unique()->after('role');
            $table->string('specialization', 120)->nullable()->after('employee_code');
            $table->string('phone', 30)->nullable()->after('specialization');
            $table->boolean('is_active')->default(true)->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'employee_code', 'specialization', 'phone', 'is_active']);
        });
    }
};
