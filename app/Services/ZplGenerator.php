<?php

namespace App\Services;

class ZplGenerator
{
    protected $dpi;

    public function __construct($dpi = 203)
    {
        $this->dpi = $dpi;
    }

    private function mmToDots($mm)
    {
        return intval($mm * ($this->dpi / 25.4));
    }

    public function generate($label, $data)
    {
        $zpl = "^XA\n";

        // ^FW - Field Orientation (Rotation)
        // 0=Normal, 1=90 deg, 2=180 deg, 3=270 deg
        $rotation = $label->rotate_180 ? 'I' : 'N';
        $zpl .= "^FW{$rotation}\n";
        
        $zpl .= "^MD" . ($label->darkness ?? 20) . "\n"; // Media Darkness
        $zpl .= "^PR" . ($label->speed ?? 4) . "\n";    // Print Rate (Speed)
        
        $width = $this->mmToDots($label->width_mm);
        $height = $this->mmToDots($label->height_mm);

        $zpl .= "^PW{$width}\n";
        $zpl .= "^LL{$height}\n";
        
        if ($label->label_gap > 0) {
            $gap = $this->mmToDots($label->label_gap);
            $zpl .= "^LS{$gap}\n"; // Label Shift
        }

        // Barcode settings
        $bHeight = ($label->barcode_height ?? 6) * 8;
        $bSize = ($label->barcode_height ?? 6) % 7;
        if ($bSize < 1) $bSize = 2;
        
        $narrow = $label->narrow_bar > 0 ? $label->narrow_bar : $bSize;

        foreach ($label->items as $item) {
            if (!$item->visible) continue;

            $x = $this->mmToDots($item->x_mm + ($label->offset_mm ?? 0));
            $y = $this->mmToDots($item->y_mm);

            $value = $data[$item->field_name] ?? '';
            if ($value === '') continue;

            if ($item->field_name === 'barcode') {
                $zpl .= "^FO{$x},{$y}\n";
                $zpl .= "^BY{$narrow}\n";
                
                if ($label->symbology === 'EAN_13') {
                    $zpl .= "^BE,{$bHeight},Y,N\n"; // EAN-13
                } else if ($label->symbology === 'CODE_39') {
                    $zpl .= "^B3,N,{$bHeight},Y,N\n"; // Code 39
                } else {
                    $zpl .= "^BC,{$bHeight},Y,N,N\n"; // Code 128 (Default)
                }
                $zpl .= "^FD{$value}^FS\n";
            } else {
                $fontDots = $item->font_size > 0 ? $item->font_size * 8 : 25;
                
                // ^A0 - Scalable Smooth Font (Tahoma-like)
                // ^A1 to ^A9 - Standard fonts
                $fontType = ($label->font_family === 'Tahoma') ? '0' : 'A';
                
                $zpl .= "^FO{$x},{$y}^A{$fontType}N,{$fontDots},{$fontDots}^FD{$value}^FS\n";
            }
        }

        $zpl .= "^XZ";

        return $zpl;
    }
}
