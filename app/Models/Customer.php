<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'branch_id',
        'code',
        'name',
        'phone',
        'email',
        'dob',
        'gender',
        'number_of_fittings',
        'preferred_language',
        'account_number',
        'smart_features',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'country',
        'pincode',
        'opening_balance',
        'current_balance',
        'is_active',
    ];

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}
