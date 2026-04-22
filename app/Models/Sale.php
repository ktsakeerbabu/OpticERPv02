<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'invoice_no','invoice_date','delivery_date','branch_id','counter',
        'customer_id','employee_id','optometrist_id','technician_id','prescription_id',
        'prescribed_by','price_group',
        'status','order_type','job_status',
        'payment_status','payment_type','card_type','payment_reference',
        'payment_approval_code','insurance_provider','insurance_company',
        'by_cash','by_card','by_bank','by_insurance','by_gift',
        'subtotal','gross_amount','discount_amount','item_discount_amount',
        'invoice_discount_percent','tax_percent','tax_amount',
        'other_tax_percent','other_tax_amount',
        'grand_total','amount_paid','balance_amount','total_quantity','remarks',
        'card_ref_number','prescription_remark',
    ];

    protected $casts = [
        'invoice_date'=>'date','delivery_date'=>'date',
        'subtotal'=>'decimal:2','gross_amount'=>'decimal:2',
        'discount_amount'=>'decimal:2','item_discount_amount'=>'decimal:2',
        'invoice_discount_percent'=>'decimal:2','tax_percent'=>'decimal:2',
        'tax_amount'=>'decimal:2','other_tax_percent'=>'decimal:2',
        'other_tax_amount'=>'decimal:2','grand_total'=>'decimal:2',
        'amount_paid'=>'decimal:2','balance_amount'=>'decimal:2',
        'by_cash'=>'decimal:2','by_card'=>'decimal:2',
        'by_bank'=>'decimal:2','by_insurance'=>'decimal:2','by_gift'=>'decimal:2',
        'total_quantity'=>'integer',
    ];

    public function branch():BelongsTo     { return $this->belongsTo(Branch::class); }
    public function customer():BelongsTo   { return $this->belongsTo(Customer::class); }
    public function employee():BelongsTo   { return $this->belongsTo(Employee::class); }
    public function optometrist():BelongsTo{ return $this->belongsTo(Employee::class,'optometrist_id'); }
    public function technician():BelongsTo { return $this->belongsTo(Employee::class,'technician_id'); }
    public function prescription():BelongsTo{ return $this->belongsTo(Prescription::class); }
    public function items():HasMany        { return $this->hasMany(SaleItem::class); }
    public function returns():HasMany      { return $this->hasMany(SaleReturn::class); }

    // Scope
    public function scopePending($q)       { return $q->where('status','confirmed')->whereIn('payment_status',['unpaid','partial'])->whereNotIn('job_status',['delivered','cancelled']); }
    public function scopeSalesOrders($q)   { return $q->where('order_type','sales_order'); }
}
