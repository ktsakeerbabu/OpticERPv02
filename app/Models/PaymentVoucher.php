<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentVoucher extends Model
{
    protected $fillable = [
        'doc_no',
        'voucher_date',
        'branch_id',
        'pay_to_type',
        'pay_to_supplier_id',
        'pay_to_account_id',
        'pay_to_name',
        'cash_bank_account_id',
        'reference_no',
        'memo',
        'is_pdc',
        'cheque_date',
        'total_amount',
        'tax_amount',
        'net_amount',
        'status',
        'posted_at',
        'posted_by',
        'created_by',
    ];

    protected $casts = [
        'voucher_date' => 'date',
        'cheque_date' => 'date',
        'is_pdc' => 'boolean',
        'total_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'posted_at' => 'datetime',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'pay_to_supplier_id');
    }

    public function payToAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'pay_to_account_id');
    }

    public function cashBankAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'cash_bank_account_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PaymentVoucherItem::class);
    }

    public function journals(): HasMany
    {
        return $this->hasMany(PaymentVoucherJournal::class);
    }
}
