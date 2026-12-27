<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BankReconciliation extends Model { protected $fillable=['bank_statement_id','account_id','branch_id','reconciled_on','book_balance','statement_balance','difference','status','completed_by']; protected $casts=['reconciled_on'=>'date','book_balance'=>'decimal:2','statement_balance'=>'decimal:2','difference'=>'decimal:2']; }
