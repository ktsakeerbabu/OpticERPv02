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
        Schema::create('lab_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('job_no')->unique();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('prescription_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sale_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->enum('status', ['received', 'in_lab', 'lens_cutting', 'assembly', 'quality_check', 'ready', 'delivered'])->default('received');
            $table->date('received_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('delivered_date')->nullable();
            $table->string('frame_type')->nullable();
            $table->string('lens_type')->nullable();
            $table->text('instructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_jobs');
    }
};
