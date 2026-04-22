@extends('layouts.app')
@section('title','Barcode Management')
@section('content')
<div class="page-header">
  <div><div class="page-title">🔖 Barcode Management</div><div class="page-sub">Generate, print and check product barcodes</div></div>
</div>
<div style="display:grid;grid-template-columns:340px 1fr;gap:16px;" class="bc-grid">
  <div style="display:flex;flex-direction:column;gap:16px;">
    <div class="card card-pad">
      <div class="section-title">Generate Label</div>
      <div class="field"><label>Select Product</label><select id="product_select" class="select2"><option value="">-- Select Product --</option>@foreach($products as $p)<option value="{{ $p->id }}" data-sku="{{ $p->sku }}" data-name="{{ $p->name }}" data-barcode="{{ $p->barcode ?? $p->sku }}">{{ $p->name }} ({{ $p->sku }})</option>@endforeach</select></div>
      <div class="input-group">
        <div class="field"><label>Copies</label><input type="number" id="copies" value="1" min="1" max="100"></div>
        <div class="field"><label>Size</label><select id="label_size"><option value="small">Small (40×20mm)</option><option value="medium" selected>Medium (60×30mm)</option><option value="large">Large (80×40mm)</option></select></div>
      </div>
      <div style="display:flex;gap:8px;">
        <button id="btn_generate" class="btn btn-primary" style="flex:1;">Generate</button>
        <button onclick="window.print()" class="btn btn-ghost">🖨 Print</button>
      </div>
    </div>
    <div class="card card-pad">
      <div class="section-title">Preview</div>
      <div id="barcode_preview" style="border:1.5px dashed var(--border);border-radius:var(--radius-md);padding:20px;min-height:100px;display:flex;align-items:center;justify-content:center;background:var(--bg);color:var(--text-3);font-size:13px;text-align:center;">
        Select a product to preview
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-pad" style="border-bottom:1px solid var(--border);padding-bottom:14px;">
      <div class="section-title" style="margin-bottom:0;">Product Barcodes</div>
    </div>
    <div class="table-wrap">
      <table class="erp-table erp-datatable">
        <thead><tr><th>Product</th><th>SKU</th><th>Barcode</th><th>Type</th></tr></thead>
        <tbody>
          @foreach($products as $p)
          <tr>
            <td style="font-weight:600;">{{ $p->name }}</td>
            <td style="font-family:monospace;font-size:12px;">{{ $p->sku }}</td>
            <td style="font-family:monospace;font-size:12px;">{{ $p->barcode ?? $p->sku }}</td>
            <td><span class="badge badge-gray">{{ ucwords(str_replace('_',' ',$p->type??'')) }}</span></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@push('styles')<style>@media print{body>*{display:none!important;}#print_area{display:block!important;}.barcode-label{border:1px solid #ccc;page-break-inside:avoid;}}@media(max-width:860px){.bc-grid{grid-template-columns:1fr!important;}}</style>@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
$(function(){
  var sizes={small:{w:150,h:60},medium:{w:220,h:90},large:{w:300,h:120}};
  function makeLabel(code,name,sku){
    var sz=sizes[$('#label_size').val()];
    var svg=document.createElementNS('http://www.w3.org/2000/svg','svg');
    try{JsBarcode(svg,code,{format:'CODE128',width:1.5,height:sz.h*.45,displayValue:true,fontSize:10,margin:4});}catch(e){JsBarcode(svg,sku||'NO-CODE',{format:'CODE128',width:1.5,height:sz.h*.45,displayValue:true,fontSize:10,margin:4});}
    var d=document.createElement('div');
    d.style.cssText='display:inline-flex;flex-direction:column;align-items:center;padding:6px;background:#fff;border:1px solid #ccc;border-radius:6px;width:'+sz.w+'px;';
    var n=document.createElement('div');
    n.style.cssText='font-size:9px;font-weight:700;text-align:center;margin-bottom:2px;max-width:'+(sz.w-8)+'px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-family:sans-serif;';
    n.textContent=name;d.appendChild(n);d.appendChild(svg);return d;
  }
  $('#btn_generate').on('click',function(){
    var opt=$('#product_select option:selected');
    if(!opt.val()){alert('Select a product first.');return;}
    var code=opt.data('barcode')||opt.data('sku');
    var name=opt.data('name');var sku=opt.data('sku');
    var copies=parseInt($('#copies').val())||1;
    $('#barcode_preview').html('').append(makeLabel(code,name,sku));
    var grid=$('#print_area').html('');
    for(var i=0;i<copies;i++)grid.append(makeLabel(code,name,sku));
  });
});
</script>
@endpush
@endsection
