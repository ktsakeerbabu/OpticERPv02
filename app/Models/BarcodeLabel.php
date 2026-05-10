<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeLabel extends Model
{
    protected $fillable = [
        'name', 'symbology', 'font_family', 'width_mm', 'height_mm', 'dpi', 
        'label_gap', 'offset_mm', 'speed', 'darkness', 'narrow_bar', 'wide_bar', 
        'rotate_180', 'disable_top_backup', 'barcode_height', 'barcode_height_option',
        'show_logo', 'logo_width', 'logo_height', 'logo_x', 'logo_y'
    ];

    public function items()
    {
        return $this->hasMany(BarcodeLabelItem::class, 'label_id');
    }
}
