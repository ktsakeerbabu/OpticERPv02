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
        Schema::table('barcode_labels', function (Blueprint $table) {
            $table->integer('barcode_height')->default(6)->after('dpi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barcode_labels', function (Blueprint $table) {
            $table->dropColumn('barcode_height');
        });
    }
};
