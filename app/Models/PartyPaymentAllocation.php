<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PartyPaymentAllocation extends Model { protected $fillable=['payment_transaction_id','invoice_transaction_id','amount','allocated_by']; protected $casts=['amount'=>'decimal:2']; public function payment(){return $this->belongsTo(PartyLedgerTransaction::class,'payment_transaction_id');} public function invoice(){return $this->belongsTo(PartyLedgerTransaction::class,'invoice_transaction_id');} }
