<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class VoucherApproval extends Model { protected $fillable=['voucher_id','user_id','action','comments']; public function voucher(){return $this->belongsTo(Voucher::class);} public function user(){return $this->belongsTo(User::class);} }
