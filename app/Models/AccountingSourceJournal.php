<?php
namespace App\Models;use Illuminate\Database\Eloquent\Model;
class AccountingSourceJournal extends Model{protected $fillable=['source_type','source_id','event','journal_entry_id','source_amount'];public function journalEntry(){return $this->belongsTo(JournalEntry::class);}}
