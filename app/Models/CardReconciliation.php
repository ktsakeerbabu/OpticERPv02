<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CardReconciliation extends Model
{
    protected $fillable = [
        'doc_no', 'date', 'bank_id', 'commission_account_id', 'location_id', 'card_type',
        'memo', 'total_amount', 'commission_amount', 'adjustment', 'net_amount',
        'commission_percent', 'status', 'created_by',
    ];

    protected $casts = [
        'date' => 'date',
        'total_amount' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'adjustment' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'commission_percent' => 'decimal:4',
    ];

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'bank_id');
    }

    public function commissionAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'commission_account_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'location_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(CardReconciliationItem::class, 'reconciliation_id');
    }
}
