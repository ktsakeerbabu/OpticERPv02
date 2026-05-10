<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barcode_label_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('label_id')->constrained('barcode_labels')->onDelete('cascade');
            $table->string('field_name', 50);
            $table->float('x_mm');
            $table->float('y_mm');
            $table->integer('font_size')->default(25);
            $table->boolean('visible')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barcode_label_items');
    }
};
