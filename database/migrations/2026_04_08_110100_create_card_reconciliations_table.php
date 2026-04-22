<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('card_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->string('doc_no')->unique();
            $table->date('date');
            $table->foreignId('bank_id')->constrained('accounts')->restrictOnDelete();
            $table->foreignId('commission_account_id')->nullable()->constrained('accounts')->nullOnDelete();
            $table->foreignId('location_id')->constrained('branches')->restrictOnDelete();
            $table->string('card_type')->nullable();
            $table->text('memo')->nullable();
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->decimal('commission_amount', 14, 2)->default(0);
            $table->decimal('adjustment', 14, 2)->default(0);
            $table->decimal('net_amount', 14, 2)->default(0);
            $table->decimal('commission_percent', 8, 4)->default(0);
            $table->enum('status', ['draft', 'posted', 'cancelled'])->default('posted');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('card_reconciliations');
    }
};
