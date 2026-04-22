<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Add optometrist/technician/salesperson fields to sales
        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'optometrist_id'))
                $table->foreignId('optometrist_id')->nullable()->constrained('employees')->nullOnDelete()->after('employee_id');
            if (!Schema::hasColumn('sales', 'technician_id'))
                $table->foreignId('technician_id')->nullable()->constrained('employees')->nullOnDelete()->after('optometrist_id');
            if (!Schema::hasColumn('sales', 'prescription_id'))
                $table->foreignId('prescription_id')->nullable()->constrained()->nullOnDelete()->after('technician_id');
            if (!Schema::hasColumn('sales', 'price_group'))
                $table->string('price_group', 50)->nullable()->default('Default')->after('prescription_id');
            if (!Schema::hasColumn('sales', 'by_cash'))
                $table->decimal('by_cash', 14, 2)->default(0)->after('insurance_provider');
            if (!Schema::hasColumn('sales', 'by_card'))
                $table->decimal('by_card', 14, 2)->default(0)->after('by_cash');
            if (!Schema::hasColumn('sales', 'by_bank'))
                $table->decimal('by_bank', 14, 2)->default(0)->after('by_card');
            if (!Schema::hasColumn('sales', 'by_insurance'))
                $table->decimal('by_insurance', 14, 2)->default(0)->after('by_bank');
            if (!Schema::hasColumn('sales', 'by_gift'))
                $table->decimal('by_gift', 14, 2)->default(0)->after('by_insurance');
            if (!Schema::hasColumn('sales', 'insurance_company'))
                $table->string('insurance_company', 100)->nullable()->after('by_gift');
            if (!Schema::hasColumn('sales', 'order_type'))
                $table->enum('order_type', ['sales_order', 'pos_sale', 'pos_delivery'])->default('sales_order')->after('status');
        });

        // Add username/password/role to employees
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'username'))
                $table->string('username', 50)->nullable()->unique()->after('name');
            if (!Schema::hasColumn('employees', 'password'))
                $table->string('password')->nullable()->after('username');
            if (!Schema::hasColumn('employees', 'role'))
                $table->enum('role', ['admin','sales_staff','optometrist','accountant','technician'])->default('sales_staff')->after('password');
            if (!Schema::hasColumn('employees', 'is_sales_person'))
                $table->boolean('is_sales_person')->default(false)->after('is_active');
        });

        // Sales returns table
        if (!Schema::hasTable('sale_returns')) {
            Schema::create('sale_returns', function (Blueprint $table) {
                $table->id();
                $table->string('return_no')->unique();
                $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
                $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
                $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
                $table->date('return_date');
                $table->enum('return_type', ['full', 'partial'])->default('partial');
                $table->enum('refund_method', ['cash', 'store_credit', 'adjustment'])->default('cash');
                $table->decimal('refund_amount', 14, 2)->default(0);
                $table->text('reason')->nullable();
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
                $table->timestamps();
            });
        }

        // Sale return items
        if (!Schema::hasTable('sale_return_items')) {
            Schema::create('sale_return_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sale_return_id')->constrained()->cascadeOnDelete();
                $table->foreignId('sale_item_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->integer('quantity');
                $table->decimal('unit_price', 12, 2)->default(0);
                $table->decimal('line_total', 12, 2)->default(0);
                $table->text('reason')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('sale_return_items');
        Schema::dropIfExists('sale_returns');
    }
};
