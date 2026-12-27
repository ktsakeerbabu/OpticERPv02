<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AccountOpeningBalance extends Model
{
    protected $fillable = ['account_id','branch_id','financial_year_id','debit','credit'];
    protected $casts = ['debit'=>'decimal:2','credit'=>'decimal:2'];
    public function account() { return $this->belongsTo(Account::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function financialYear() { return $this->belongsTo(FinancialYear::class); }
}
