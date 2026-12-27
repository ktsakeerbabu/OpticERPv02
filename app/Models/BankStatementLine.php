<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BankStatementLine extends Model { protected $fillable=['bank_statement_id','transaction_date','reference_no','description','debit','credit','amount','line_hash','status','matched_transaction_id']; protected $casts=['transaction_date'=>'date','debit'=>'decimal:2','credit'=>'decimal:2','amount'=>'decimal:2']; public function statement(){return $this->belongsTo(BankStatement::class,'bank_statement_id');} public function matchedTransaction(){return $this->belongsTo(CashBankTransaction::class,'matched_transaction_id');}}
