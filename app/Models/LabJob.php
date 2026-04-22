<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabJob extends Model
{
    protected $fillable = [
        'job_no', 'branch_id', 'customer_id', 'prescription_id', 'sale_id', 'technician_id',
        'status', 'received_date', 'due_date', 'delivered_date',
        'frame_type', 'lens_type', 'instructions',
    ];

    protected $casts = [
        'received_date' => 'date',
        'due_date' => 'date',
        'delivered_date' => 'date',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'technician_id');
    }
}
