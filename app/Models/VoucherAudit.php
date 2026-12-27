<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class VoucherAudit extends Model { protected $fillable=['voucher_id','user_id','action','from_status','to_status','remarks','ip_address']; public function voucher(){return $this->belongsTo(Voucher::class);} public function user(){return $this->belongsTo(User::class);} }
