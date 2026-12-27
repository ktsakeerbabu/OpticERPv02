<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PettyCashAccount extends Model { protected $fillable=['account_id','branch_id','name','opening_float','current_float','custodian','is_active']; protected $casts=['opening_float'=>'decimal:2','current_float'=>'decimal:2','is_active'=>'boolean']; public function account(){return $this->belongsTo(Account::class);} public function branch(){return $this->belongsTo(Branch::class);} public function transactions(){return $this->hasMany(PettyCashTransaction::class);}}
