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
        Schema::create('barcode_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barcode_setting_id')->constrained()->cascadeOnDelete();
            $table->string('field_name'); // Company, Item Code, etc.
            $table->string('field_label')->nullable(); // Actual display text or select value (e.g., "AL DAR OPTICS", "Actual Price")
            $table->boolean('enabled')->default(true);
            $table->decimal('x', 8, 2)->default(0);
            $table->decimal('y', 8, 2)->default(0);
            $table->integer('font_size')->default(12);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barcode_fields');
    }
};
