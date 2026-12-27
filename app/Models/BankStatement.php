<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BankStatement extends Model { protected $fillable=['account_id','branch_id','statement_no','statement_date','opening_balance','closing_balance','file_name','imported_by']; protected $casts=['statement_date'=>'date','opening_balance'=>'decimal:2','closing_balance'=>'decimal:2']; public function account(){return $this->belongsTo(Account::class);} public function branch(){return $this->belongsTo(Branch::class);} public function lines(){return $this->hasMany(BankStatementLine::class);}}
