<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PartyLedgerTransaction extends Model
{
    protected $fillable=['party_type','customer_id','supplier_id','branch_id','financial_year_id','transaction_date','transaction_type','reference_no','source_type','source_id','debit','credit','description','is_posted','posted_by'];
    protected $casts=['transaction_date'=>'date','debit'=>'decimal:2','credit'=>'decimal:2','is_posted'=>'boolean'];
    public function customer(){return $this->belongsTo(Customer::class);}
    public function supplier(){return $this->belongsTo(Supplier::class);}
    public function branch(){return $this->belongsTo(Branch::class);}
    public function allocations(){return $this->hasMany(PartyPaymentAllocation::class,'payment_transaction_id');}
    public function allocatedTo(){return $this->hasMany(PartyPaymentAllocation::class,'invoice_transaction_id');}
}
