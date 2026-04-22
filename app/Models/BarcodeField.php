<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarcodeField extends Model
{
    protected $fillable = [
        'barcode_setting_id', 'field_name', 'field_label', 'enabled', 'x', 'y', 'font_size'
    ];

    public function setting(): BelongsTo
    {
        return $this->belongsTo(BarcodeSetting::class, 'barcode_setting_id');
    }
}
