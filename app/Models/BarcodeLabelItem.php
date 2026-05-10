<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeLabelItem extends Model
{
    protected $fillable = [
        'label_id',
        'field_name',
        'x_mm',
        'y_mm',
        'font_size',
        'visible'
    ];

    public function label()
    {
        return $this->belongsTo(BarcodeLabel::class, 'label_id');
    }
}
