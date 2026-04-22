<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Print</title>
    <style>
        body { margin: 0; padding: 12px; font-family: Arial, sans-serif; background: #fff; color: #000; }
        .toolbar { display:flex; gap:8px; margin-bottom:10px; }
        .btn { padding:8px 14px; border-radius:8px; border:1px solid #d1d5db; background:#f8fafc; cursor:pointer; font-weight:700; }
        .btn-primary { background:#0ea5e9; color:#fff; border-color:#0284c7; }
        .sheet { display:flex; flex-wrap:wrap; gap: 8px; }
        .label {
            position: relative;
            background: #fff;
            border: 1px dashed #e5e7eb;
            overflow: hidden;
            page-break-inside: avoid;
        }
        .label .txt { position:absolute; white-space:nowrap; font-weight:700; }
        .label .barcode { position:absolute; }
        @media print {
            .toolbar { display:none !important; }
            body { padding: 0; }
            .label { border: none; }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
</head>
<body>
    <div class="toolbar">
        <button class="btn btn-primary" onclick="window.print()">🖨 Print</button>
        <button class="btn" onclick="window.close()">✕ Close</button>
    </div>

    @php
        $mmToPx = 4; // screen render scale; print will scale by browser
        $wPx = (int) round(($setting->label_width ?? 60) * $mmToPx);
        $hPx = (int) round(($setting->label_height ?? 30) * $mmToPx);
        $enabledFields = $setting->fields->where('enabled', true)->values();
        $sym = strtoupper($setting->symbology ?? 'CODE128');
        $font = $setting->text_font ?? 'Arial';
        $barcodeHeightMm = (int) ($setting->barcode_height_val ?? 10);
        $barcodeHeightPx = max(24, (int) round($barcodeHeightMm * $mmToPx));
    @endphp

    <div class="sheet" id="sheet">
        @foreach($labels as $row)
            @for($i=0; $i < ($row['copies'] ?? 1); $i++)
                <div class="label" style="width: {{ $wPx }}px; height: {{ $hPx }}px; font-family: {{ $font }};">
                    @foreach($enabledFields as $f)
                        @php
                            $x = (float) ($f->x ?? 0);
                            $y = (float) ($f->y ?? 0);
                            $size = (float) ($f->font_size ?? 8);
                            $left = (int) round($x * $mmToPx);
                            $top  = (int) round($y * $mmToPx);

                            $value = $f->field_label;
                            $name = strtolower($f->field_name ?? '');
                            if ($name === 'item name') $value = $row['name'];
                            if ($name === 'item code') $value = $row['sku'];
                            if ($name === 'barcode') $value = $row['barcode'];
                            if ($name === 'human readable barcode') $value = $row['barcode'];
                            if ($name === 'price') $value = 'QR ' . number_format((float)($row['price'] ?? 0), 2);
                        @endphp

                        @if(strtolower($f->field_name) === 'barcode')
                            <svg class="barcode"
                                 data-code="{{ $row['barcode'] }}"
                                 data-format="{{ $sym }}"
                                 style="left: {{ $left }}px; top: {{ $top }}px;"
                                 width="{{ max(40, $wPx - $left - 4) }}"
                                 height="{{ $barcodeHeightPx }}"></svg>
                        @elseif(strtolower($f->field_name) === 'human readable barcode')
                            <div class="txt" style="left: {{ $left }}px; top: {{ $top }}px; font-size: {{ max(8, $size) }}px;">
                                {{ $row['barcode'] }}
                            </div>
                        @else
                            <div class="txt" style="left: {{ $left }}px; top: {{ $top }}px; font-size: {{ max(8, $size) }}px;">
                                {{ $value }}
                            </div>
                        @endif
                    @endforeach
                </div>
            @endfor
        @endforeach
    </div>

    <script>
        (function () {
            document.querySelectorAll('svg.barcode').forEach(function (svg) {
                var code = svg.dataset.code || '';
                var fmt = svg.dataset.format || 'CODE128';
                try {
                    JsBarcode(svg, code, {
                        format: fmt,
                        displayValue: false,
                        margin: 0,
                        width: 1.2,
                        height: parseInt(svg.getAttribute('height'), 10) || 48
                    });
                } catch (e) {
                    console.error(e);
                }
            });
        })();
    </script>
</body>
</html>

