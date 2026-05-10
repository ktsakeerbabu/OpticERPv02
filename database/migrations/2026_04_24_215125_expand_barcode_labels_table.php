<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barcode_labels', function (Blueprint $table) {
            $table->string('symbology', 50)->default('EAN_13')->after('name');
            $table->string('font_family', 50)->default('Tahoma')->after('symbology');
            $table->integer('label_gap')->default(0)->after('height_mm');
            $table->integer('offset_mm')->default(0)->after('label_gap');
            $table->integer('speed')->default(0)->after('offset_mm');
            $table->integer('darkness')->default(20)->after('speed');
            $table->integer('narrow_bar')->default(0)->after('darkness');
            $table->integer('wide_bar')->default(0)->after('narrow_bar');
            $table->boolean('rotate_180')->default(false)->after('wide_bar');
            $table->boolean('disable_top_backup')->default(false)->after('rotate_180');
            $table->string('barcode_height_option', 20)->default('XS')->after('barcode_height');
            $table->boolean('show_logo')->default(false)->after('barcode_height_option');
            $table->integer('logo_width')->default(0)->after('show_logo');
            $table->integer('logo_height')->default(0)->after('logo_width');
            $table->integer('logo_x')->default(0)->after('logo_height');
            $table->integer('logo_y')->default(0)->after('logo_x');
        });
    }

    public function down(): void
    {
        Schema::table('barcode_labels', function (Blueprint $table) {
            $table->dropColumn([
                'symbology', 'font_family', 'label_gap', 'offset_mm', 'speed', 
                'darkness', 'narrow_bar', 'wide_bar', 'rotate_180', 'disable_top_backup',
                'barcode_height_option', 'show_logo', 'logo_width', 'logo_height', 'logo_x', 'logo_y'
            ]);
        });
    }
};
