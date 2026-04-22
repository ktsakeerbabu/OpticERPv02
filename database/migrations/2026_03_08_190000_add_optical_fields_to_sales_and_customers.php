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
        Schema::table('customers', function (Blueprint $table) {
            $table->unsignedInteger('number_of_fittings')->default(0)->after('gender');
            $table->string('preferred_language', 50)->nullable()->after('number_of_fittings');
            $table->string('account_number', 50)->nullable()->after('preferred_language');
            $table->string('smart_features')->nullable()->after('account_number');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->date('delivery_date')->nullable()->after('invoice_date');
            $table->string('counter', 50)->nullable()->after('branch_id');
            $table->string('prescribed_by')->nullable()->after('employee_id');

            $table->string('job_status', 20)->default('received')->after('status');

            $table->decimal('gross_amount', 14, 2)->default(0)->after('subtotal');
            $table->decimal('item_discount_amount', 14, 2)->default(0)->after('discount_amount');
            $table->decimal('invoice_discount_percent', 5, 2)->default(0)->after('item_discount_amount');
            $table->decimal('tax_percent', 5, 2)->default(0)->after('invoice_discount_percent');
            $table->decimal('other_tax_percent', 5, 2)->default(0)->after('tax_percent');
            $table->decimal('other_tax_amount', 14, 2)->default(0)->after('tax_amount');
            $table->integer('total_quantity')->default(0)->after('balance_amount');

            $table->string('payment_type', 20)->nullable()->after('payment_status');
            $table->string('card_type', 50)->nullable()->after('payment_type');
            $table->string('payment_reference', 100)->nullable()->after('card_type');
            $table->string('payment_approval_code', 100)->nullable()->after('payment_reference');
            $table->string('insurance_provider', 100)->nullable()->after('payment_approval_code');
        });

        Schema::table('sale_items', function (Blueprint $table) {
            $table->string('item_type', 30)->nullable()->after('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropColumn('item_type');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn([
                'delivery_date',
                'counter',
                'prescribed_by',
                'job_status',
                'gross_amount',
                'item_discount_amount',
                'invoice_discount_percent',
                'tax_percent',
                'other_tax_percent',
                'other_tax_amount',
                'total_quantity',
                'payment_type',
                'card_type',
                'payment_reference',
                'payment_approval_code',
                'insurance_provider',
            ]);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn([
                'number_of_fittings',
                'preferred_language',
                'account_number',
                'smart_features',
            ]);
        });
    }
};

