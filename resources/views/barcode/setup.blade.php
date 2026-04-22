@extends('layouts.app')
@section('title', 'Barcode Setup Wizard')

@section('content')
<div class="barcode-setup-container" style="background:var(--bg);padding:15px;font-family:Tahoma, sans-serif;font-size:12px;color:#333;">
    {{-- Header / Toolbar --}}
    <div style="background:#f0f0f0;border:1px solid #ccc;padding:8px 12px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;">
        <div style="display:flex;gap:15px;align-items:center;">
            <div style="display:flex;align-items:center;gap:5px;">
                <label>Style:</label>
                <select id="style_name" style="padding:2px 5px;">
                    <option value="DEFAULT">DEFAULT</option>
                    @foreach($settings as $s)
                        <option value="{{ $s->style_name }}" data-id="{{ $s->id }}">{{ $s->style_name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;align-items:center;gap:5px;">
                <label>Symbology:</label>
                <select id="symbology" style="padding:2px 5px;">
                    <option value="EAN13">EAN_13</option>
                    <option value="CODE128">Code128</option>
                    <option value="CODE39">Code39</option>
                    <option value="UPC">UPC</option>
                </select>
            </div>
            <div style="display:flex;align-items:center;gap:5px;">
                <label>Text Font:</label>
                <select id="text_font" style="padding:2px 5px;">
                    <option value="Tahoma">Tahoma</option>
                    <option value="Arial">Arial</option>
                    <option value="Verdana">Verdana</option>
                </select>
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 400px;gap:15px;">
        {{-- Left Panel: Configuration --}}
        <div>
            {{-- Label Dimensions --}}
            <fieldset style="border:1px solid #ccc;padding:10px;margin-bottom:15px;border-radius:4px;">
                <legend style="padding:0 5px;font-weight:700;">Barcode Label Dimension (1 to 150 m.m)</legend>
                <div style="display:grid;grid-template-columns:repeat(4, 1fr);gap:10px;align-items:center;">
                    <div style="display:flex;align-items:center;gap:5px;">
                        <label style="width:60px;">Height:</label>
                        <input type="number" id="label_height" value="16" style="width:60px;padding:2px 5px;text-align:right;">
                    </div>
                    <div style="display:flex;align-items:center;gap:5px;">
                        <label style="width:60px;">Width:</label>
                        <input type="number" id="label_width" value="65" style="width:60px;padding:2px 5px;text-align:right;">
                    </div>
                    <div style="grid-column: span 2; display:flex; gap:15px;">
                        <label><input type="checkbox" id="rotate_180"> Rotate Label 180</label>
                        <label><input type="checkbox" id="disable_top_backup"> Disable Top of Form Backup</label>
                    </div>
                    
                    <div style="display:flex;align-items:center;gap:5px;">
                        <label style="width:60px;">Label Gap:</label>
                        <input type="number" id="label_gap" value="0" style="width:60px;padding:2px 5px;text-align:right;">
                    </div>
                    <div style="display:flex;align-items:center;gap:5px;">
                        <label style="width:60px;">Offset(+/-):</label>
                        <input type="number" id="offset" value="0" style="width:60px;padding:2px 5px;text-align:right;">
                    </div>
                    <div style="display:flex;align-items:center;gap:5px;">
                        <label style="width:60px;">Lines:</label>
                        <input type="number" id="lines" value="0" style="width:60px;padding:2px 5px;text-align:right;">
                    </div>
                    <div></div>

                    <div style="display:flex;align-items:center;gap:5px;">
                        <label style="width:60px;">Speed:</label>
                        <input type="number" id="speed" value="0" style="width:60px;padding:2px 5px;text-align:right;">
                    </div>
                    <div style="display:flex;align-items:center;gap:5px;">
                        <label style="width:60px;">Darkness:</label>
                        <input type="number" id="darkness" value="20" style="width:60px;padding:2px 5px;text-align:right;">
                    </div>
                    <div style="display:flex;align-items:center;gap:5px;">
                        <label style="width:60px;">Characters:</label>
                        <input type="number" id="characters" value="0" style="width:60px;padding:2px 5px;text-align:right;">
                    </div>
                    <div></div>

                    <div style="display:flex;align-items:center;gap:5px;">
                        <label style="width:60px;">Narrow Bar:</label>
                        <input type="number" id="narrow_bar" value="0" style="width:60px;padding:2px 5px;text-align:right;">
                    </div>
                    <div style="display:flex;align-items:center;gap:5px;">
                        <label style="width:60px;">Wide Bar:</label>
                        <input type="number" id="wide_bar" value="0" style="width:60px;padding:2px 5px;text-align:right;">
                    </div>
                </div>
            </fieldset>

            {{-- Label Attributes Tabs --}}
            <div style="border:1px solid #ccc;border-radius:4px;overflow:hidden;">
                <div style="background:#e0e0e0;display:flex;border-bottom:1px solid #ccc;">
                    <div style="padding:5px 20px;background:#fff;border-right:1px solid #ccc;font-weight:700;">Label-1</div>
                    <div style="padding:5px 20px;color:#666;cursor:pointer;">Label-2</div>
                </div>
                <div style="padding:10px;">
                    <table style="width:100%;border-collapse:collapse;" id="attributes-table">
                        <thead>
                            <tr style="text-align:left;border-bottom:1px solid #ccc;">
                                <th style="padding:5px;">Label Attributes (in m.m)</th>
                                <th style="padding:5px;text-align:center;color:red;width:60px;">X</th>
                                <th style="padding:5px;text-align:center;color:red;width:60px;">Y</th>
                                <th style="padding:5px;text-align:center;color:red;width:60px;">Size</th>
                            </tr>
                        </thead>
                        <tbody id="fields-body">
                            {{-- Field Rows will be generated by JS --}}
                        </tbody>
                    </table>
                    <div style="margin-top:10px;display:flex;justify-content:space-between;align-items:center;">
                        <div style="color:red;font-weight:700;">
                            Note: B.Size = Size mod 7<br>
                            B.Height = Size X 8
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <label>Bar Code Height:</label>
                            <input type="number" id="barcode_height_val" value="6" style="width:50px;padding:2px 5px;text-align:right;">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Panel: Preview & Printer --}}
        <div style="display:flex;flex-direction:column;gap:15px;">
            <fieldset style="border:1px solid #ccc;padding:10px;border-radius:4px;flex:1;min-height:300px;">
                <legend style="padding:0 5px;font-weight:700;">Label Preview</legend>
                <div id="preview-area" style="position:relative;background:#fff;border:1px solid #999;margin:0 auto;overflow:hidden;box-shadow:0 0 10px rgba(0,0,0,0.1);">
                    {{-- Dynamically rendered elements --}}
                </div>
            </fieldset>

            <div style="border:1px solid #ccc;padding:10px;border-radius:4px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div style="display:flex;align-items:center;gap:5px;">
                        <label>Printer Port:</label>
                        <select id="printer_port" style="flex:1;padding:2px 5px;">
                            <option value="USB001">USB001</option>
                            <option value="LPT1">LPT1</option>
                            <option value="COM1">COM1</option>
                        </select>
                    </div>
                    <div style="display:flex;align-items:center;gap:5px;">
                        <label>Language:</label>
                        <select id="printer_language" style="flex:1;padding:2px 5px;">
                            <option value="ZPL">ZPL</option>
                            <option value="EPL">EPL</option>
                        </select>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:5px;margin-bottom:10px;">
                    <label style="white-space:nowrap;">Default Printer:</label>
                    <input type="text" id="default_printer" value="Zebra ZM400 (203 dpi) - ZPL" style="flex:1;padding:2px 5px;">
                </div>

                <fieldset style="border:1px solid #ccc;padding:8px;border-radius:4px;margin-bottom:10px;">
                    <legend style="padding:0 5px;">Barcode Height Option</legend>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:5px;">
                        <label><input type="radio" name="bh" value="XS" checked> Extra Short (XS)</label>
                        <label><input type="radio" name="bh" value="M"> Medium (M)</label>
                        <label><input type="radio" name="bh" value="XT"> Extra Tall (XT)</label>
                        <label><input type="radio" name="bh" value="S"> Short (S)</label>
                        <label><input type="radio" name="bh" value="T"> Tall (T)</label>
                    </div>
                    <div style="margin-top:8px;display:flex;align-items:center;gap:10px;justify-content:space-between;">
                        <label><input type="checkbox" id="show_logo"> Logo</label>
                        <div style="display:flex;gap:5px;align-items:center;">
                            <input type="number" id="logo_width" value="0" style="width:40px;text-align:right;">
                            <span style="color:red;font-size:10px;">Width</span>
                        </div>
                        <div style="display:flex;gap:5px;align-items:center;">
                            <input type="number" id="logo_height" value="0" style="width:40px;text-align:right;">
                            <span style="color:red;font-size:10px;">Height</span>
                        </div>
                    </div>
                </fieldset>

                <div style="display:flex;justify-content:flex-end;gap:10px;">
                    <button id="btn-apply" style="background:#4a7c44;color:#fff;border:1px solid #333;padding:5px 20px;font-weight:700;cursor:pointer;">Apply</button>
                    <button id="btn-delete" style="background:#f0f0f0;border:1px solid #333;padding:5px 20px;cursor:pointer;">Delete</button>
                    <button onclick="window.location.href='/dashboard'" style="background:#444;color:#fff;border:1px solid #333;padding:5px 20px;cursor:pointer;">Exit</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
(function(){
    const FIELDS_CONFIG = [
        { name: 'Company', label: 'AL DAR OPTICS', type: 'text' },
        { name: 'Item Code', label: 'ITM-001', type: 'text' },
        { name: 'Item Name', label: 'Ray-Ban Wayfarer', type: 'text' },
        { name: 'Price', label: 'Actual Price', type: 'select', options: ['Actual Price', 'MRP'] },
        { name: 'Barcode', label: '123456789012', type: 'barcode' },
        { name: 'Human Readable Barcode', label: '123456789012', type: 'text' },
        { name: 'Color', label: 'Black', type: 'text' },
        { name: 'Size', label: '54mm', type: 'text' },
        { name: 'Cost Code', label: 'Actual Cost', type: 'select', options: ['Actual Cost', 'Encoded'] },
        { name: 'Comments', label: 'Q.R:', type: 'text' },
        { name: 'Brand', label: 'Ray-Ban', type: 'text' },
        { name: 'Part/Model', label: 'RB2140', type: 'text' },
        { name: 'Prod. Date', label: '2024-01-01', type: 'text' },
        { name: 'Expiry Date', label: '2026-01-01', type: 'text' },
        { name: 'Supplier', label: 'Code', type: 'select', options: ['Code', 'Name'] },
        { name: 'Origin', label: 'Italy', type: 'text' }
    ];

    const DEFAULT_FIELDS = {
        'Company': { enabled: true, x: 40, y: 1, size: 6 },
        'Item Code': { enabled: true, x: 1, y: 13, size: 7 },
        'Item Name': { enabled: true, x: 40, y: 4, size: 6 },
        'Price': { enabled: true, x: 40, y: 13, size: 7 },
        'Barcode': { enabled: true, x: 0, y: 2, size: 40 },
        'Human Readable Barcode': { enabled: true, x: 0, y: 0, size: 0 },
        'Comments': { enabled: true, x: 40, y: 9, size: 7 },
        'Part/Model': { enabled: true, x: 40, y: 7, size: 6 },
        'Supplier': { enabled: false, x: 13, y: 13, size: 6 }
    };

    function renderFieldRows() {
        const body = document.getElementById('fields-body');
        body.innerHTML = '';
        FIELDS_CONFIG.forEach(f => {
            const def = DEFAULT_FIELDS[f.name] || { enabled: false, x: 0, y: 0, size: 0 };
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td style="padding:2px 5px;">
                    <div style="display:flex;align-items:center;gap:5px;">
                        <input type="checkbox" class="f-enable" ${def.enabled ? 'checked' : ''} data-field="${f.name}">
                        <label>${f.name}</label>
                        ${f.type === 'select' ? 
                            `<select class="f-label" style="padding:0 3px;font-size:10px;flex:1;">${f.options.map(o => `<option value="${o}">${o}</option>`).join('')}</select>` : 
                            `<input type="text" class="f-label" value="${f.label}" style="padding:0 3px;font-size:10px;flex:1;">`
                        }
                    </div>
                </td>
                <td style="padding:2px;"><input type="number" class="f-x" value="${def.x}" style="width:100%;padding:0 3px;text-align:center;"></td>
                <td style="padding:2px;"><input type="number" class="f-y" value="${def.y}" style="width:100%;padding:0 3px;text-align:center;"></td>
                <td style="padding:2px;"><input type="number" class="f-size" value="${def.size}" style="width:100%;padding:0 3px;text-align:center;"></td>
            `;
            body.appendChild(tr);
        });

        // Wire up change events
        document.querySelectorAll('.f-enable, .f-label, .f-x, .f-y, .f-size').forEach(el => {
            el.addEventListener('input', updatePreview);
        });
    }

    function updatePreview() {
        const width = document.getElementById('label_width').value;
        const height = document.getElementById('label_height').value;
        const preview = document.getElementById('preview-area');
        
        // Scale factor: 1mm = 4px for better visibility on screen
        const scale = 4;
        preview.style.width = (width * scale) + 'px';
        preview.style.height = (height * scale) + 'px';
        preview.innerHTML = '';

        const rows = document.querySelectorAll('#fields-body tr');
        rows.forEach(tr => {
            const enabled = tr.querySelector('.f-enable').checked;
            if (!enabled) return;

            const name = tr.querySelector('.f-enable').dataset.field;
            const label = tr.querySelector('.f-label').value;
            const x = tr.querySelector('.f-x').value;
            const y = tr.querySelector('.f-y').value;
            const size = tr.querySelector('.f-size').value;

            const el = document.createElement('div');
            el.style.position = 'absolute';
            el.style.left = (x * scale) + 'px';
            el.style.top = (y * scale) + 'px';
            
            if (name === 'Barcode') {
                const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
                svg.id = "barcode-svg";
                el.appendChild(svg);
                preview.appendChild(el);
                try {
                    JsBarcode(svg, "123456789012", {
                        format: document.getElementById('symbology').value,
                        width: 1,
                        height: size * scale / 2,
                        displayValue: false,
                        margin: 0
                    });
                } catch(e) { console.error(e); }
            } else {
                el.textContent = label === 'Actual Price' ? 'Price: ###.##' : (label === 'Actual Cost' ? 'Cost: ###' : label);
                el.style.fontSize = (size * 1.5) + 'px'; // scaling font size for better readability
                el.style.whiteSpace = 'nowrap';
                el.style.fontWeight = 'bold';
                preview.appendChild(el);
            }
        });
    }

    // Initialize
    renderFieldRows();
    updatePreview();

    // Global listeners
    ['label_width', 'label_height', 'symbology', 'barcode_height_val'].forEach(id => {
        document.getElementById(id).addEventListener('input', updatePreview);
    });

    document.getElementById('btn-apply').onclick = function() {
        const fields = [];
        document.querySelectorAll('#fields-body tr').forEach(tr => {
            fields.push({
                field_name: tr.querySelector('.f-enable').dataset.field,
                field_label: tr.querySelector('.f-label').value,
                enabled: tr.querySelector('.f-enable').checked,
                x: tr.querySelector('.f-x').value,
                y: tr.querySelector('.f-y').value,
                font_size: tr.querySelector('.f-size').value
            });
        });

        const data = {
            style_name: document.getElementById('style_name').value,
            symbology: document.getElementById('symbology').value,
            text_font: document.getElementById('text_font').value,
            label_height: document.getElementById('label_height').value,
            label_width: document.getElementById('label_width').value,
            label_gap: document.getElementById('label_gap').value,
            offset: document.getElementById('offset').value,
            speed: document.getElementById('speed').value,
            darkness: document.getElementById('darkness').value,
            rotate_180: document.getElementById('rotate_180').checked,
            disable_top_backup: document.getElementById('disable_top_backup').checked,
            lines: document.getElementById('lines').value,
            characters: document.getElementById('characters').value,
            printer_port: document.getElementById('printer_port').value,
            printer_language: document.getElementById('printer_language').value,
            default_printer: document.getElementById('default_printer').value,
            barcode_height_option: document.querySelector('input[name="bh"]:checked').value,
            barcode_height_val: document.getElementById('barcode_height_val').value,
            show_logo: document.getElementById('show_logo').checked,
            logo_width: document.getElementById('logo_width').value,
            logo_height: document.getElementById('logo_height').value,
            fields: fields
        };

        fetch('{{ route("barcode-settings.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(r => r.json())
        .then(d => {
            if(d.success) alert('Barcode configuration applied successfully!');
            else alert('Error saving configuration: ' + (d.message || 'Validation/Server error'));
        });
    };

})();
</script>
@endpush

<style>
    .barcode-setup-container input[type="number"]::-webkit-inner-spin-button,
    .barcode-setup-container input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none; margin: 0;
    }
    .barcode-setup-container fieldset { background: #f9f9f9; }
    .barcode-setup-container table thead th { font-size: 11px; text-transform: uppercase; background: #eee; }
    .barcode-setup-container .btn-ghost { background: #eee; border: 1px solid #999; }
</style>
@endsection
