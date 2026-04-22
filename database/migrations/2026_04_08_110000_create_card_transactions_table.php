<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('card_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->nullable()->constrained('sales')->nullOnDelete();
            $table->string('invoice_no');
            $table->date('date');
            $table->string('customer_name')->nullable();
            $table->string('card_type')->nullable();
            $table->string('card_last4', 10)->nullable();
            $table->decimal('amount', 14, 2);
            $table->foreignId('branch_id')->constrained('branches');
            $table->boolean('is_reconciled')->default(false);
            $table->timestamps();

            $table->index(['is_reconciled', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('card_transactions');
    }
};
