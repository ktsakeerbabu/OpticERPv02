<div class="section-title">Label fields — positions in millimeters</div>
<div class="table-wrap">
<table class="erp-table"><thead><tr><th>Show</th><th>Field</th><th>X (mm)</th><th>Y (mm)</th><th>Font</th></tr></thead>
<tbody id="items-body">
@foreach(['company','item_code','item_name','price','barcode','human_readable_barcode','color','size','brand','part_model','supplier','comments'] as $field)
<tr>
<td><input class="item-visible" type="checkbox" name="items[{{ $loop->index }}][visible]" value="1" onchange="updatePreview()"></td>
<td><input type="hidden" name="items[{{ $loop->index }}][field_name]" value="{{ $field }}">{{ ucwords(str_replace('_', ' ', $field)) }}</td>
<td><input aria-label="{{ $field }} X" class="item-x" type="number" min="0" max="150" step="0.1" name="items[{{ $loop->index }}][x_mm]" value="0" oninput="updatePreview()"></td>
<td><input aria-label="{{ $field }} Y" class="item-y" type="number" min="0" max="150" step="0.1" name="items[{{ $loop->index }}][y_mm]" value="0" oninput="updatePreview()"></td>
<td><input aria-label="{{ $field }} font" class="item-font" type="number" min="1" max="30" name="items[{{ $loop->index }}][font_size]" value="3" oninput="updatePreview()"></td>
</tr>
@endforeach
</tbody></table></div>
