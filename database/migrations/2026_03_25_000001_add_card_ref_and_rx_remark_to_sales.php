<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'card_ref_number'))
                $table->string('card_ref_number', 100)->nullable()->after('card_type');
            if (!Schema::hasColumn('sales', 'prescription_remark'))
                $table->text('prescription_remark')->nullable()->after('remarks');
        });
    }

    public function down(): void {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['card_ref_number', 'prescription_remark']);
        });
    }
};
