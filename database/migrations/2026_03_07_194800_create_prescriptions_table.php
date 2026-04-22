<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->date('prescribed_at');
            $table->string('doctor_name')->nullable();
            $table->string('doctor_notes')->nullable();
            $table->string('pd')->nullable();
            $table->string('lens_recommendation')->nullable();

            // Right eye (OD)
            $table->string('od_sphere')->nullable();
            $table->string('od_cylinder')->nullable();
            $table->string('od_axis')->nullable();
            $table->string('od_add')->nullable();

            // Left eye (OS)
            $table->string('os_sphere')->nullable();
            $table->string('os_cylinder')->nullable();
            $table->string('os_axis')->nullable();
            $table->string('os_add')->nullable();

            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
