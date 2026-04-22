<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarcodeSetting extends Model
{
    protected $fillable = [
        'style_name', 'symbology', 'label_width', 'label_height', 'label_gap', 
        'offset', 'speed', 'darkness', 'rotate_180', 'disable_top_backup', 
        'lines', 'characters', 'printer_port', 'printer_language', 'default_printer', 
        'barcode_height_option', 'barcode_height_val', 'show_logo', 'logo_width', 
        'logo_height', 'disable_currency', 'avoid_decimal', 'text_font'
    ];

    public function fields(): HasMany
    {
        return $this->hasMany(BarcodeField::class);
    }
}
