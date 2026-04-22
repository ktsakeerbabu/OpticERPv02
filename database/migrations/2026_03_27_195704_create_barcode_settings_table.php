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
        Schema::create('barcode_settings', function (Blueprint $table) {
            $table->id();
            $table->string('style_name');
            $table->string('symbology')->default('EAN_13');
            $table->string('text_font')->default('Tahoma');
            $table->decimal('label_height', 8, 2)->default(16);
            $table->decimal('label_width', 8, 2)->default(65);
            $table->decimal('label_gap', 8, 2)->default(0);
            $table->decimal('offset', 8, 2)->default(0);
            $table->integer('speed')->default(0);
            $table->integer('darkness')->default(20);
            $table->integer('narrow_bar')->default(0);
            $table->integer('wide_bar')->default(0);
            $table->boolean('rotate_180')->default(false);
            $table->boolean('disable_top_backup')->default(false);
            $table->integer('lines')->default(0);
            $table->integer('characters')->default(0);
            $table->string('printer_port')->nullable();
            $table->string('printer_language')->default('ZPL');
            $table->string('default_printer')->nullable();
            $table->string('barcode_height_option')->default('XS'); // Extra Short, Short, etc.
            $table->integer('barcode_height_val')->default(6);
            $table->boolean('show_logo')->default(false);
            $table->integer('logo_width')->default(0);
            $table->integer('logo_height')->default(0);
            $table->boolean('disable_currency')->default(false);
            $table->boolean('avoid_decimal')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barcode_settings');
    }
};
