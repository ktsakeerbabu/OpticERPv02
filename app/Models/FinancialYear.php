<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FinancialYear extends Model
{
    protected $fillable = ['name','starts_on','ends_on','is_active','is_closed'];
    protected $casts = ['starts_on'=>'date','ends_on'=>'date','is_active'=>'boolean','is_closed'=>'boolean'];
    public function openingBalances() { return $this->hasMany(AccountOpeningBalance::class); }
}
