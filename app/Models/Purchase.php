<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    protected $fillable = [
        'purchase_no', 'doc_no', 'po_no', 'b_ref_no', 'purchase_date', 'due_date',
        'branch_id', 'supplier_id', 'status', 'gross_amount',
        'subtotal', 'discount_amount', 'tax_amount', 'charges', 'net_amount', 'grand_total',
        'remarks', 'created_by'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'due_date' => 'date',
        'gross_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'charges' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }
}
