<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prescription extends Model
{
    protected $fillable = [
        'customer_id', 'branch_id', 'prescribed_at', 'doctor_name', 'doctor_notes',
        'pd', 'lens_recommendation',
        'od_sphere', 'od_cylinder', 'od_axis', 'od_add',
        'os_sphere', 'os_cylinder', 'os_axis', 'os_add',
        'remarks',
    ];

    protected $casts = [
        'prescribed_at' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
