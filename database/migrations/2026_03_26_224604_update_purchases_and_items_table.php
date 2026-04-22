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
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('doc_no')->nullable()->after('purchase_no');
            $table->string('po_no')->nullable()->after('doc_no');
            $table->string('b_ref_no')->nullable()->after('po_no');
            $table->date('due_date')->nullable()->after('purchase_date');
            $table->decimal('charges', 15, 2)->default(0)->after('tax_amount');
            $table->decimal('net_amount', 15, 2)->default(0)->after('charges');
            $table->foreignId('created_by')->nullable()->constrained('users')->after('remarks');
        });

        Schema::table('purchase_items', function (Blueprint $table) {
            $table->string('item_code')->nullable()->after('product_id');
            $table->renameColumn('unit_cost', 'rate');
            $table->decimal('amount', 15, 2)->default(0)->after('tax_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_items', function (Blueprint $table) {
            $table->dropColumn(['item_code', 'amount']);
            $table->renameColumn('rate', 'unit_cost');
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropColumn(['doc_no', 'po_no', 'b_ref_no', 'due_date', 'charges', 'net_amount', 'created_by']);
        });
    }
};
