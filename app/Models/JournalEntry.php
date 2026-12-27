<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JournalEntry extends Model
{
    protected $fillable = ['entry_no','entry_date','branch_id','financial_year_id','status','source_type','source_id','narration','posted_at','posted_by','created_by'];
    protected $casts = ['entry_date'=>'date','posted_at'=>'datetime'];
    public function lines() { return $this->hasMany(JournalEntryLine::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function financialYear() { return $this->belongsTo(FinancialYear::class); }
}
