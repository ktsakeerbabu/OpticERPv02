<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barcode_labels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->integer('width_mm');
            $table->integer('height_mm');
            $table->integer('dpi')->default(203);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barcode_labels');
    }
};
