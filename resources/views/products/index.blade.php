@extends('layouts.app')
@section('title','Products')

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">👓 Products</div>
    <div class="page-sub">Frames, lenses, contact lenses &amp; accessories</div>
  </div>
  <div style="display:flex;gap:8px;">
    <a href="{{ route('product-categories.index') }}" class="btn btn-ghost btn-sm">Categories</a>
    <a href="{{ route('brands.index') }}" class="btn btn-ghost btn-sm">Brands</a>
    <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('bulk-import-modal').style.display='flex'">📥 Bulk CSV</button>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead>
        <tr>
          <th>SKU</th>
          <th>Name</th>
          <th>Category</th>
          <th>Brand</th>
          <th>Type</th>
          <th style="text-align:right;">Purchase</th>
          <th style="text-align:right;">Selling</th>
          <th>Status</th>
          <th style="width:80px;text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $p)
        <tr>
          <td><span style="font-family:monospace;font-size:12px;background:var(--bg);padding:2px 8px;border-radius:6px;">{{ $p->sku }}</span></td>
          <td style="font-weight:600;">
            <div>{{ $p->name }}</div>
            @if($p->name_ar)<div style="color:var(--c-primary);font-size:13px;" dir="rtl">{{ $p->name_ar }}</div>@endif
            @if($p->barcode)<div style="font-size:11px;color:var(--text-3);">🔖 {{ $p->barcode }}</div>@endif
          </td>
          <td>{{ $p->category?->name ?? '—' }}</td>
          <td>{{ $p->brand?->name ?? '—' }}</td>
          <td>
            @php $tc=match($p->type??''){
              'frame'=>'badge-blue','lens'=>'badge-teal','contact_lens'=>'badge-orange',default=>'badge-gray'}; @endphp
            <span class="badge {{ $tc }}">{{ ucwords(str_replace('_',' ',$p->type??'—')) }}</span>
          </td>
          <td style="text-align:right;">QR {{ number_format($p->purchase_price,2) }}</td>
          <td style="text-align:right;font-weight:700;color:var(--c-primary-d);">QR {{ number_format($p->selling_price,2) }}</td>
          <td>
            <span class="badge {{ $p->is_active ? 'badge-green' : 'badge-red' }}">{{ $p->is_active ? 'Active' : 'Inactive' }}</span>
          </td>
          <td style="text-align:center;">
            <div style="display:flex;gap:4px;justify-content:center;">
              <button type="button" class="btn btn-ghost btn-sm" onclick="printBarcode({{ json_encode(['id'=>$p->id,'name'=>$p->name,'sku'=>$p->sku,'barcode'=>$p->barcode??$p->sku]) }})" title="Print Barcode">🔖</button>
              <a href="{{ route('products.edit', $p->id) }}" class="btn btn-ghost btn-sm" title="Edit">✏️</a>
              <form action="{{ route('products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product? This will also remove its stock records.');" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--c-red);" title="Delete">🗑️</button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="products-pagination" style="padding:12px 16px;">{{ $products->links() }}</div>
</div>

<div id="bulk-import-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;padding:20px;">
  <div class="card card-pad" style="width:100%;max-width:560px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <div class="section-title" style="margin:0;">📥 Bulk Import Products</div>
      <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('bulk-import-modal').style.display='none'">✕</button>
    </div>
    <p style="font-size:13px;color:var(--text-2);margin-bottom:14px;">Upload a CSV using the template. Missing SKU and barcode values are generated automatically. New category, brand, and supplier names are created from the CSV. <strong>quantity</strong> is added as opening stock in the first active branch.</p>
    <a href="{{ route('products.import-template') }}" class="btn btn-ghost btn-sm" style="margin-bottom:16px;">⬇ Download CSV Template</a>
    <form method="post" action="{{ route('products.import-csv') }}" enctype="multipart/form-data">
      @csrf
      <div class="field">
        <label>CSV File *</label>
        <input type="file" name="file" accept=".csv,text/csv" required>
        <div style="font-size:11px;color:var(--text-3);margin-top:5px;">Required columns: name, category, purchase_price, selling_price. SKU, barcode, and quantity are optional. Maximum 10 MB.</div>
      </div>
      <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:16px;">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('bulk-import-modal').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-primary">Import Products</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('styles')
<style>
.products-pagination nav .px-4.py-2 {
  padding: 5px 9px;
  font-size: 12px;
  line-height: 1.25;
}
.products-pagination nav .px-2.py-2 {
  padding: 5px 7px;
}
.products-pagination nav svg {
  width: 16px;
  height: 16px;
}
.products-pagination nav .gap-2 {
  gap: 5px;
}
@media print {
  body > * { display: none !important; }
  #barcode-print-area { display: block !important; }
  .barcode-label { border: 1px solid #ccc; page-break-inside: avoid; display: inline-flex !important; }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
function printBarcode(product) {
    const code = product.barcode || product.sku;
    const name = product.name;
    const sku = product.sku;
    
    // Create print area if not exists
    let printArea = document.getElementById('barcode-print-area');
    if (!printArea) {
        printArea = document.createElement('div');
        printArea.id = 'barcode-print-area';
        printArea.style.display = 'none';
        document.body.appendChild(printArea);
    }
    printArea.innerHTML = '';

    const label = makeLabel(code, name, sku);
    label.classList.add('barcode-label');
    printArea.appendChild(label);
    
    window.print();
}

function makeLabel(code, name, sku) {
    const sz = {w: 220, h: 90}; // Medium size
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    try {
        JsBarcode(svg, code, {
            format: 'CODE128',
            width: 1.5,
            height: sz.h * 0.45,
            displayValue: true,
            fontSize: 10,
            margin: 4
        });
    } catch (e) {
        JsBarcode(svg, sku || 'NO-CODE', {
            format: 'CODE128',
            width: 1.5,
            height: sz.h * 0.45,
            displayValue: true,
            fontSize: 10,
            margin: 4
        });
    }
    
    const d = document.createElement('div');
    d.style.cssText = 'display:inline-flex;flex-direction:column;align-items:center;padding:6px;background:#fff;border:1px solid #ccc;border-radius:6px;width:' + sz.w + 'px;';
    
    const n = document.createElement('div');
    n.style.cssText = 'font-size:9px;font-weight:700;text-align:center;margin-bottom:2px;max-width:' + (sz.w - 8) + 'px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-family:sans-serif;';
    n.textContent = name;
    
    d.appendChild(n);
    d.appendChild(svg);
    return d;
}
</script>
@endpush
