<?php
namespace App\Models;use Illuminate\Database\Eloquent\Model;
class SaleCollection extends Model{protected $fillable=['sale_id','branch_id','collection_date','amount','payment_type','card_type','reference_no','approval_code','journal_entry_id','created_by'];protected $casts=['collection_date'=>'date','amount'=>'decimal:2'];public function sale(){return $this->belongsTo(Sale::class);}public function journalEntry(){return $this->belongsTo(JournalEntry::class);}}
