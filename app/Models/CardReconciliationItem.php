<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardReconciliationItem extends Model
{
    protected $fillable = ['reconciliation_id', 'transaction_id', 'amount'];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function reconciliation(): BelongsTo
    {
        return $this->belongsTo(CardReconciliation::class, 'reconciliation_id');
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(CardTransaction::class, 'transaction_id');
    }
}
