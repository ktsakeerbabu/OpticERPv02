<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SaleReturn extends Model
{
    protected $fillable = [
        'return_no','sale_id','customer_id','branch_id','employee_id',
        'return_date','return_type','refund_method','refund_amount','reason','status',
    ];
    protected $casts = ['return_date'=>'date','refund_amount'=>'decimal:2'];

    public function sale():BelongsTo     { return $this->belongsTo(Sale::class); }
    public function customer():BelongsTo { return $this->belongsTo(Customer::class); }
    public function branch():BelongsTo   { return $this->belongsTo(Branch::class); }
    public function employee():BelongsTo { return $this->belongsTo(Employee::class); }
    public function items():HasMany      { return $this->hasMany(SaleReturnItem::class); }
}
