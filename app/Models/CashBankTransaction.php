<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CashBankTransaction extends Model { protected $fillable=['account_id','offset_account_id','branch_id','financial_year_id','transaction_date','transaction_type','amount','reference_no','cheque_no','cheque_date','cheque_status','remarks','status','journal_entry_id','created_by','posted_by','posted_at']; protected $casts=['transaction_date'=>'date','cheque_date'=>'date','amount'=>'decimal:2','posted_at'=>'datetime']; public function account(){return $this->belongsTo(Account::class);} public function offsetAccount(){return $this->belongsTo(Account::class,'offset_account_id');} public function branch(){return $this->belongsTo(Branch::class);} public function journalEntry(){return $this->belongsTo(JournalEntry::class);}}
