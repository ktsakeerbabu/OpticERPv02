<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PettyCashTransaction extends Model { protected $fillable=['petty_cash_account_id','branch_id','expense_account_id','transaction_date','transaction_type','amount','reference_no','remarks','attachment_path','journal_entry_id','created_by']; protected $casts=['transaction_date'=>'date','amount'=>'decimal:2']; public function pettyCashAccount(){return $this->belongsTo(PettyCashAccount::class);} public function expenseAccount(){return $this->belongsTo(Account::class,'expense_account_id');} }
