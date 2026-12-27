<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('party_ledger_transactions', function (Blueprint $table) {
            $table->id();
            $table->enum('party_type',['customer','supplier']);
            $table->foreignId('customer_id')->nullable()->constrained('customers')->cascadeOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('financial_year_id')->nullable()->constrained('financial_years')->nullOnDelete();
            $table->date('transaction_date');
            $table->string('transaction_type');
            $table->string('reference_no');
            $table->string('source_type')->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->decimal('debit',14,2)->default(0);
            $table->decimal('credit',14,2)->default(0);
            $table->text('description')->nullable();
            $table->boolean('is_posted')->default(true);
            $table->foreignId('posted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['party_type','source_type','source_id','transaction_type']);
            $table->index(['party_type','customer_id','transaction_date']);
            $table->index(['party_type','supplier_id','transaction_date']);
        });
        Schema::create('party_payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_transaction_id')->constrained('party_ledger_transactions')->cascadeOnDelete();
            $table->foreignId('invoice_transaction_id')->constrained('party_ledger_transactions')->cascadeOnDelete();
            $table->decimal('amount',14,2);
            $table->foreignId('allocated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['payment_transaction_id','invoice_transaction_id']);
        });
        Schema::create('party_accounting_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('party_transaction_id')->nullable()->constrained('party_ledger_transactions')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->text('remarks')->nullable();
            $table->string('ip_address',45)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { foreach(['party_accounting_audits','party_payment_allocations','party_ledger_transactions'] as $table)Schema::dropIfExists($table); }
};
