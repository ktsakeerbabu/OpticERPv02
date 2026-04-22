<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('doc_no')->unique();
            $table->date('voucher_date');
            $table->foreignId('branch_id')->constrained('branches');

            $table->enum('pay_to_type', ['supplier', 'account', 'other'])->default('other');
            $table->foreignId('pay_to_supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('pay_to_account_id')->nullable()->constrained('accounts')->nullOnDelete();
            $table->string('pay_to_name')->nullable();

            $table->foreignId('cash_bank_account_id')->constrained('accounts')->restrictOnDelete();
            $table->string('reference_no')->nullable();
            $table->text('memo')->nullable();
            $table->boolean('is_pdc')->default(false);
            $table->date('cheque_date')->nullable();

            $table->decimal('total_amount', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('net_amount', 14, 2)->default(0);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_vouchers');
    }
};
