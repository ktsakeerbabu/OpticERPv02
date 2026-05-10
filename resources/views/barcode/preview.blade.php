<!DOCTYPE html>
<html>
<head>
    <title>Label Preview</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f1f5f9; }
        .preview-container { 
            background: #fff; 
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); 
            border-radius: 8px; 
            padding: 24px; 
            max-width: 500px; 
            margin: 0 auto; 
        }
        .label-box { 
            position: relative; 
            border: 2px solid #334155; 
            margin: 20px auto; 
            background: #fff;
            overflow: hidden;
        }
        .label-item {
            position: absolute;
            white-space: nowrap;
            color: #000;
        }
        .barcode-placeholder {
            border: 1px dashed #94a3b8;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #64748b;
        }
        h3 { margin-top: 0; color: #1e293b; }
        .info { font-size: 14px; color: #64748b; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="preview-container">
        <h3>Label Preview: {{ $label->name }}</h3>
        <div class="info">Size: {{ $label->width_mm }}mm x {{ $label->height_mm }}mm ({{ $label->dpi }} DPI)</div>
        
        @php
            $scale = 4; // Scale for screen visibility (1mm = 4px)
            $width_px = $label->width_mm * $scale;
            $height_px = $label->height_mm * $scale;
        @endphp

        <div class="label-box" style="width: {{ $width_px }}px; height: {{ $height_px }}px;">
            @foreach($label->items as $item)
                @if($item->visible)
                    @php
                        $left = $item->x_mm * $scale;
                        $top = $item->y_mm * $scale;
                        $fontSize = ($item->font_size / 203) * 25.4 * $scale; // Estimate font size in px
                    @endphp
                    
                    @if($item->field_name === 'barcode')
                        <div class="label-item barcode-placeholder" style="left: {{ $left }}px; top: {{ $top }}px; width: {{ $width_px * 0.7 }}px; height: 40px;">
                            ||||| BARCODE |||||
                        </div>
                    @else
                        <div class="label-item" style="left: {{ $left }}px; top: {{ $top }}px; font-size: {{ $fontSize }}px; font-weight: bold;">
                            {{ strtoupper(str_replace('_', ' ', $item->field_name)) }}
                        </div>
                    @endif
                @endif
            @endforeach
        </div>
        
        <div style="margin-top: 20px; text-align: center;">
            <button onclick="window.close()" style="padding: 8px 16px; background: #64748b; color: #fff; border: none; border-radius: 6px; cursor: pointer;">Close Preview</button>
        </div>
    </div>
</body>
</html>
