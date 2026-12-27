<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PartyAccountingAudit extends Model { protected $fillable=['party_transaction_id','user_id','action','remarks','ip_address']; }
