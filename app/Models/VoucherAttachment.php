<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class VoucherAttachment extends Model { protected $fillable=['voucher_id','uploaded_by','disk','path','original_name','mime_type','size']; public function voucher(){return $this->belongsTo(Voucher::class);} }
