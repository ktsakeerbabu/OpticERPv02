<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Voucher extends Model
{
    protected $fillable=['voucher_no','voucher_type','voucher_date','branch_id','financial_year_id','reference_no','customer_id','supplier_id','remarks','status','total_debit','total_credit','journal_entry_id','created_by','submitted_by','submitted_at','approved_by','approved_at','rejected_by','rejected_at','posted_by','posted_at','reversed_by','reversed_at'];
    protected $casts=['voucher_date'=>'date','submitted_at'=>'datetime','approved_at'=>'datetime','rejected_at'=>'datetime','posted_at'=>'datetime','reversed_at'=>'datetime','total_debit'=>'decimal:2','total_credit'=>'decimal:2'];
    public const TYPES=['payment'=>'Payment Voucher','receipt'=>'Receipt Voucher','journal'=>'Journal Voucher','contra'=>'Contra Voucher','debit_note'=>'Debit Note','credit_note'=>'Credit Note'];
    public const STATUSES=['draft','submitted','approved','rejected','posted','reversed'];
    public function lines(){return $this->hasMany(VoucherLine::class);}
    public function branch(){return $this->belongsTo(Branch::class);}
    public function financialYear(){return $this->belongsTo(FinancialYear::class);}
    public function customer(){return $this->belongsTo(Customer::class);}
    public function supplier(){return $this->belongsTo(Supplier::class);}
    public function journalEntry(){return $this->belongsTo(JournalEntry::class);}
    public function approvals(){return $this->hasMany(VoucherApproval::class);}
    public function attachments(){return $this->hasMany(VoucherAttachment::class);}
    public function audits(){return $this->hasMany(VoucherAudit::class);}
}
