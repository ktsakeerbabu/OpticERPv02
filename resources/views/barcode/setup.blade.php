@extends('layouts.app')
@section('title', 'Barcode Settings')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">⚙️ Barcode Setup Wizard</div>
        <div class="page-sub">Configure ZPL label parameters and positioning (203 DPI)</div>
    </div>
    <div style="display:flex;gap:8px;">
        <button type="button" class="btn btn-primary" onclick="addNewLabel()">+ Create New Style</button>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 400px;gap:20px;">
        {{-- Left: Configuration --}}
        <div class="card card-pad" style="max-height: calc(100vh - 160px); overflow-y: auto;">
            <form action="{{ route('barcode.setup.store') }}" method="POST" id="label-form">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <input type="hidden" id="selected-label-id" value="">
                
                {{-- Top Bar: Style, Symbology, Font --}}
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:15px;margin-bottom:20px;padding-bottom:15px;border-bottom:1px solid var(--border);">
                    <div class="field">
                        <label>Style Name</label>
                        <input type="text" name="name" id="l-name" value="DEFAULT" required>
                    </div>
                    <div class="field">
                        <label>Symbology</label>
                        <select name="symbology" id="l-symbology">
                            <option value="EAN_13">EAN_13</option>
                            <option value="CODE_128">CODE_128</option>
                            <option value="CODE_39">CODE_39</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Text Font</label>
                        <select name="font_family" id="l-font">
                            <option value="Tahoma">Tahoma (Font 0)</option>
                            <option value="Arial">Arial (Font A)</option>
                        </select>
                    </div>
                </div>

                {{-- Dimensions & Printer Settings --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-bottom:20px;">
                    <div>
                        <div class="section-title">Barcode Label Dimension (1 to 150 m.m)</div>
                        <div style="display:grid;grid-template-columns:repeat(4, 1fr);gap:8px;">
                            <div class="field"><label>Height</label><input type="number" name="height_mm" id="l-height" value="16" oninput="updatePreview()"></div>
                            <div class="field"><label>Width</label><input type="number" name="width_mm" id="l-width" value="65" oninput="updatePreview()"></div>
                            <div class="field"><label>Gap</label><input type="number" name="label_gap" id="l-gap" value="0"></div>
                            <div class="field"><label>Offset</label><input type="number" name="offset_mm" id="l-offset" value="0"></div>
                            
                            <div class="field"><label>Speed</label><input type="number" name="speed" id="l-speed" value="0"></div>
                            <div class="field"><label>Darkness</label><input type="number" name="darkness" id="l-darkness" value="20"></div>
                            <div class="field"><label>Narrow</label><input type="number" name="narrow_bar" id="l-narrow" value="0"></div>
                            <div class="field"><label>Wide</label><input type="number" name="wide_bar" id="l-wide" value="0"></div>
                        </div>
                        <div style="display:flex;gap:15px;margin-top:10px;">
                            <label style="display:flex;align-items:center;gap:6px;font-size:12px;">
                                <input type="checkbox" name="rotate_180" id="l-rotate" value="1"> Rotate Label 180
                            </label>
                            <label style="display:flex;align-items:center;gap:6px;font-size:12px;">
                                <input type="checkbox" name="disable_top_backup" id="l-backup" value="1"> Disable Top of Form
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <div class="section-title">Printer & Logo</div>
                        <div class="field">
                            <label>Default Printer</label>
                            <input type="text" value="Zebra ZM400 (203 dpi) - ZPL" readonly style="background:var(--bg);color:var(--text-3);">
                            <input type="hidden" name="dpi" value="203">
                        </div>
                        <div style="display:flex;align-items:center;gap:15px;">
                            <label style="display:flex;align-items:center;gap:6px;font-size:12px;font-weight:700;">
                                <input type="checkbox" name="show_logo" id="l-show-logo" value="1"> Logo
                            </label>
                            <div style="display:grid;grid-template-columns:repeat(4, 1fr);gap:5px;">
                                <input type="number" name="logo_width" id="l-logo-w" placeholder="W" value="0" title="Width">
                                <input type="number" name="logo_height" id="l-logo-h" placeholder="H" value="0" title="Height">
                                <input type="number" name="logo_x" id="l-logo-x" placeholder="X" value="0" title="X Position">
                                <input type="number" name="logo_y" id="l-logo-y" placeholder="Y" value="0" title="Y Position">
                            </div>
                        </div>
                    </div>
                </div>



                @include('barcode.fields')
                {{-- Bottom Bar: Barcode Options & Actions --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;align-items:flex-end;gap:20px;">
                    <div>
                        <div class="section-title">Barcode Height Option</div>
                        <div style="display:flex;flex-wrap:wrap;gap:12px;font-size:12px;">
                            <label><input type="radio" name="barcode_height_option" value="XS" checked> Extra Short (XS)</label>
                            <label><input type="radio" name="barcode_height_option" value="S"> Short (S)</label>
                            <label><input type="radio" name="barcode_height_option" value="M"> Medium (M)</label>
                            <label><input type="radio" name="barcode_height_option" value="T"> Tall (T)</label>
                            <label><input type="radio" name="barcode_height_option" value="XT"> Extra Tall (XT)</label>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;margin-top:15px;">
                            <label style="font-size:13px;font-weight:600;">Bar Code Height:</label>
                            <input type="number" name="barcode_height" id="l-barcode-height" value="6" style="width:80px;text-align:center;" oninput="updatePreview()">
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        <button type="submit" class="btn btn-primary" style="background:#4d603b;border:none;">Apply</button>
                        <button type="button" class="btn btn-primary" style="background:#4d603b;border:none;" onclick="deleteSelectedLabel()">Delete</button>
                        <a href="{{ route('settings.company') }}" class="btn btn-primary" style="background:#4d603b;border:none;">Exit</a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Right: Preview & List --}}
        <div style="display:flex;flex-direction:column;gap:20px;">
            <div class="card card-pad">
                <div class="section-title">Label Preview</div>
                <div id="designer-preview-container" style="background:var(--bg);padding:40px;border-radius:8px;border:1.5px dashed var(--border);min-height:250px;display:flex;align-items:center;justify-content:center;overflow:auto;">
                    <div id="designer-preview" style="position:relative;background:#fff;border:1px solid #333;box-shadow:0 0 15px rgba(0,0,0,0.1);">
                        {{-- Dynamically rendered --}}
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-pad" style="border-bottom:1px solid var(--border);"><div class="section-title" style="margin-bottom:0;">Saved Label Styles</div></div>
                <div class="table-wrap">
                    <table class="erp-table">
                        <thead><tr><th>Name</th><th>Size</th><th>Symbology</th><th style="text-align:right;">Actions</th></tr></thead>
                        <tbody>
                            @foreach($labels as $l)
                            <tr class="label-row {{ $loop->first ? 'active' : '' }}" onclick="editLabel({{ json_encode($l) }}, {{ json_encode($l->items) }})">
                                <td style="font-weight:600;">{{ $l->name }}</td>
                                <td>{{ $l->width_mm }}x{{ $l->height_mm }}</td>
                                <td>{{ $l->symbology }}</td>
                                <td style="text-align:right;"><a href="{{ route('barcode.preview', $l->id) }}" target="_blank" class="btn btn-ghost btn-xs">👁</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .label-row { cursor: pointer; transition: background .15s; }
    .label-row:hover { background: var(--c-primary-l); }
    .label-row.active { background: var(--c-primary-l); border-left: 3px solid var(--c-primary); }
    .preview-item { position: absolute; white-space: nowrap; font-family: 'Courier New', Courier, monospace; color: #000; font-weight: bold; }
    .preview-barcode { border: 1px dashed #999; background: #f9f9f9; display: flex; align-items: center; justify-content: center; font-size: 8px; color: #666; }
    input[type="number"] { padding: 4px 6px; min-height: 28px; }
    .field label { margin-bottom: 2px; }
    .section-title { color: #800000; border-bottom: 1px solid #ccc; padding-bottom: 4px; margin-top: 10px; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    function updatePreview() {
        const width = parseFloat(document.getElementById('l-width').value) || 0;
        const height = parseFloat(document.getElementById('l-height').value) || 0;
        const bHeightInput = parseFloat(document.getElementById('l-barcode-height').value) || 6;
        const symbology = document.getElementById('l-symbology').value;
        const showLogo = document.getElementById('l-show-logo').checked;
        const scale = 5; // 1mm = 5px for visibility

        const preview = document.getElementById('designer-preview');
        preview.style.width = (width * scale) + 'px';
        preview.style.height = (height * scale) + 'px';
        preview.innerHTML = '';

        // Add Logo if visible
        if (showLogo) {
            const lw = parseFloat(document.getElementById('l-logo-w').value) || 10;
            const lh = parseFloat(document.getElementById('l-logo-h').value) || 10;
            const lx = parseFloat(document.getElementById('l-logo-x').value) || 0;
            const ly = parseFloat(document.getElementById('l-logo-y').value) || 0;
            
            const logo = document.createElement('div');
            logo.style.cssText = `position:absolute;left:${lx*scale}px;top:${ly*scale}px;width:${lw*scale}px;height:${lh*scale}px;border:1px solid #ddd;background:#f5f5f5;display:flex;align-items:center;justify-content:center;font-size:8px;color:#999;`;
            logo.textContent = 'LOGO';
            preview.appendChild(logo);
        }

        const rows = document.querySelectorAll('#items-body tr');
        rows.forEach(row => {
            const fieldName = row.querySelector('input[type="hidden"]').value;
            const x = parseFloat(row.querySelector('.item-x').value) || 0;
            const y = parseFloat(row.querySelector('.item-y').value) || 0;
            const font = parseFloat(row.querySelector('.item-font').value) || 0;
            const visible = row.querySelector('.item-visible').checked;

            if (!visible) return;

            const item = document.createElement('div');
            item.className = 'preview-item';
            item.style.left = (x * scale) + 'px';
            item.style.top = (y * scale) + 'px';
            
            if (fieldName === 'barcode') {
                const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
                svg.id = "barcode-svg";
                item.appendChild(svg);
                preview.appendChild(item);
                
                try {
                    JsBarcode(svg, "123456789012", {
                        format: symbology === 'EAN_13' ? "EAN13" : "CODE128",
                        width: 1.5,
                        height: bHeightInput * 4,
                        displayValue: false,
                        margin: 0
                    });
                } catch(e) { console.error(e); }
            } else {
                const fontSize = (font > 0 ? font : 6) * 1.5; 
                item.style.fontSize = fontSize + 'px';
                item.textContent = fieldName.toUpperCase().replace('_', ' ');
                preview.appendChild(item);
            }
        });
    }

    function addNewLabel() {
        document.getElementById('label-form').reset();
        document.getElementById('label-form').action = "{{ route('barcode.setup.store') }}";
        document.getElementById('form-method').value = "POST";
        document.getElementById('selected-label-id').value = "";
        document.querySelectorAll('.label-row').forEach(r => r.classList.remove('active'));
        updatePreview();
    }

    function editLabel(label, items) {
        const form = document.getElementById('label-form');
        form.action = `/barcode/setup/${label.id}`;
        document.getElementById('form-method').value = "PUT";
        document.getElementById('selected-label-id').value = label.id;
        
        document.querySelectorAll('.label-row').forEach(r => r.classList.remove('active'));
        // Find row and highlight
        Array.from(document.querySelectorAll('.label-row')).forEach(r => {
            if(r.textContent.includes(label.name)) r.classList.add('active');
        });

        document.getElementById('l-name').value = label.name;
        document.getElementById('l-symbology').value = label.symbology;
        document.getElementById('l-font').value = label.font_family;
        document.getElementById('l-width').value = label.width_mm;
        document.getElementById('l-height').value = label.height_mm;
        document.getElementById('l-gap').value = label.label_gap;
        document.getElementById('l-offset').value = label.offset_mm;
        document.getElementById('l-speed').value = label.speed;
        document.getElementById('l-darkness').value = label.darkness;
        document.getElementById('l-narrow').value = label.narrow_bar;
        document.getElementById('l-wide').value = label.wide_bar;
        document.getElementById('l-rotate').checked = label.rotate_180 == 1;
        document.getElementById('l-backup').checked = label.disable_top_backup == 1;
        document.getElementById('l-barcode-height').value = label.barcode_height || 6;
        
        if (label.show_logo) {
            document.getElementById('l-show-logo').checked = true;
            document.getElementById('l-logo-w').value = label.logo_width;
            document.getElementById('l-logo-h').value = label.logo_height;
            document.getElementById('l-logo-x').value = label.logo_x;
            document.getElementById('l-logo-y').value = label.logo_y;
        } else {
            document.getElementById('l-show-logo').checked = false;
        }

        const radios = document.getElementsByName('barcode_height_option');
        for(let r of radios) { if(r.value === label.barcode_height_option) r.checked = true; }

        document.querySelectorAll('#items-body tr').forEach(r => {
            r.querySelector('.item-visible').checked = false;
        });

        items.forEach(item => {
            const row = Array.from(document.querySelectorAll('#items-body tr')).find(r => 
                r.querySelector('input[type="hidden"]').value === item.field_name
            );
            if (row) {
                row.querySelector('.item-x').value = item.x_mm;
                row.querySelector('.item-y').value = item.y_mm;
                row.querySelector('.item-font').value = item.font_size;
                row.querySelector('.item-visible').checked = item.visible == 1;
            }
        });

        updatePreview();
    }

    function deleteSelectedLabel() {
        const id = document.getElementById('selected-label-id').value;
        if(!id) return alert('Please select a label style first');
        if(!confirm('Delete this label style?')) return;
        
        const f = document.createElement('form');
        f.method = 'POST';
        f.action = `/barcode/setup/${id}`;
        f.innerHTML = `@csrf @method('DELETE')`;
        document.body.appendChild(f);
        f.submit();
    }

    document.addEventListener('DOMContentLoaded', updatePreview);
</script>
@endpush
@endsection
