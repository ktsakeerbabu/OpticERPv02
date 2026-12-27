<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->string('account_group')->default('General')->after('subtype');
            $table->enum('nature', ['debit', 'credit'])->default('debit')->after('account_group');
            $table->decimal('opening_debit', 14, 2)->default(0)->after('currency');
            $table->decimal('opening_credit', 14, 2)->default(0)->after('opening_debit');
            $table->boolean('allow_posting')->default(true)->after('is_active');
            $table->boolean('is_control')->default(false)->after('allow_posting');
            $table->foreignId('default_branch_id')->nullable()->after('parent_id')->constrained('branches')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropForeign(['default_branch_id']);
            $table->dropColumn(['account_group', 'nature', 'opening_debit', 'opening_credit', 'allow_posting', 'is_control', 'default_branch_id']);
        });
    }
};
