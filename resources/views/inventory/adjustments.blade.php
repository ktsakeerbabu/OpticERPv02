@extends('layouts.app')
@section('title','Stock Adjustment')
@section('content')
<div class="page-header">
  <div><div class="page-title">⚖️ Stock Adjustment</div><div class="page-sub">Manually adjust stock levels for any branch & product</div></div>
  <button class="btn btn-ghost btn-sm" type="button" onclick="document.getElementById('import-adjust-modal').style.display='block'">📥 Import Opening</button>
</div>
<div style="display:grid;grid-template-columns:400px 1fr;gap:16px;" class="inv-grid">
  <div class="card card-pad">
    <div class="section-title">Adjust Stock</div>
    @if(session('success'))<div class="alert alert-success">✅ {{ session('success') }}</div>@endif
    <form method="post" action="{{ route('inventory.adjustments.save') }}">
      @csrf
      <div class="field"><label>Branch *</label><select name="branch_id" class="select2" required><option value="">Select branch</option>@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select></div>
      <div class="field"><label>Product *</label><select name="product_id" class="select2" required><option value="">Select product</option>@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }} ({{ $p->sku }})</option>@endforeach</select></div>
      <div class="field">
        <label>Adjustment Quantity</label>
        <input type="number" name="quantity" value="{{ old('quantity',0) }}" placeholder="Use negative to reduce stock">
        <div style="font-size:11px;color:var(--text-3);margin-top:4px;">Positive = add stock · Negative = remove stock</div>
      </div>
      <div class="field"><label>Reason</label><input type="text" name="reason" placeholder="e.g. Damaged, Returned, Count correction"></div>
      <button type="submit" class="btn btn-primary" style="width:100%;">✓ Apply Adjustment</button>
    </form>
  </div>
  <div class="card">
    <div class="card-pad" style="border-bottom:1px solid var(--border);padding-bottom:14px;">
      <div class="section-title" style="margin-bottom:0;">Current Stock Levels</div>
    </div>
    <div class="table-wrap">
      <table class="erp-table erp-datatable">
        <thead><tr><th>Branch</th><th>Product</th><th>SKU</th><th style="text-align:right;">Qty</th><th style="text-align:right;">Reserved</th><th style="text-align:right;">Reorder</th><th>Status</th></tr></thead>
        <tbody>
          @foreach(\App\Models\BranchProductStock::with(['branch','product'])->orderBy('branch_id')->get() as $s)
          <tr>
            <td>{{ $s->branch?->name }}</td>
            <td style="font-weight:600;">{{ $s->product?->name }}</td>
            <td style="font-family:monospace;font-size:12px;">{{ $s->product?->sku }}</td>
            <td style="text-align:right;font-weight:700;color:{{ $s->quantity <= $s->reorder_level ? 'var(--c-red)' : 'var(--text-1)' }};">{{ $s->quantity }}</td>
            <td style="text-align:right;color:var(--c-orange);">{{ $s->reserved_quantity }}</td>
            <td style="text-align:right;">{{ $s->reorder_level }}</td>
            <td>@if($s->quantity <= 0)<span class="badge badge-red">Out of Stock</span>@elseif($s->quantity <= $s->reorder_level)<span class="badge badge-orange">Low Stock</span>@else<span class="badge badge-green">OK</span>@endif</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
<div id="import-adjust-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.35);z-index:50;">
  <div class="card card-pad" style="max-width:520px;margin:8vh auto;">
    <div class="section-title">Import Opening Stock (CSV)</div>
    <form method="post" action="{{ route('inventory.adjustments.import') }}" enctype="multipart/form-data">
      @csrf
      <div class="field">
        <label>Branch</label>
        <select name="branch_id" class="select2" required>
          @foreach($branches as $b)
            <option value="{{ $b->id }}">{{ $b->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label>CSV File</label>
        <input type="file" name="file" accept=".csv" required>
        <div style="font-size:11px;color:var(--text-3);">Format: <code>sku,qty</code> (header required)</div>
      </div>
      <div style="display:flex;gap:8px;justify-content:flex-end;">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('import-adjust-modal').style.display='none'">Close</button>
        <button type="submit" class="btn btn-primary">Import</button>
      </div>
    </form>
  </div>
</div>
@push('styles')<style>@media(max-width:860px){.inv-grid{grid-template-columns:1fr!important;}}</style>@endpush
@endsection
