<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('card_reconciliation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reconciliation_id')->constrained('card_reconciliations')->cascadeOnDelete();
            $table->foreignId('transaction_id')->constrained('card_transactions')->restrictOnDelete();
            $table->decimal('amount', 14, 2);
            $table->timestamps();

            $table->unique(['reconciliation_id', 'transaction_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('card_reconciliation_items');
    }
};
