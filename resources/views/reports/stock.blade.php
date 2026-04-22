@extends('layouts.app')
@section('title','📦 Stock Report')
@section('content')
<div class="page-header">
  <div><div class="page-title">📦 Stock Report</div><div class="page-sub">By location, brand &amp; category</div></div>
  <button onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
</div>

<form method="get" class="card card-pad" style="margin-bottom:12px;display:grid;grid-template-columns:repeat(4,minmax(160px,1fr));gap:10px;align-items:end;">
  <div class="field" style="margin:0;">
    <label>Location (Branch)</label>
    <select name="branch_id" class="select2">
      <option value="">All locations</option>
      @foreach($branches as $b)
        <option value="{{ $b->id }}" @selected((string)$branchId === (string)$b->id)>{{ $b->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="field" style="margin:0;">
    <label>Brand</label>
    <select name="brand_id" class="select2">
      <option value="">All brands</option>
      @foreach($brands as $br)
        <option value="{{ $br->id }}" @selected((string)$brandId === (string)$br->id)>{{ $br->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="field" style="margin:0;">
    <label>Category</label>
    <select name="category_id" class="select2">
      <option value="">All categories</option>
      @foreach($categories as $c)
        <option value="{{ $c->id }}" @selected((string)$categoryId === (string)$c->id)>{{ $c->name }}</option>
      @endforeach
    </select>
  </div>
  <div><button type="submit" class="btn btn-primary">Apply filters</button></div>
</form>

<div class="card card-pad" style="margin-bottom:12px;display:flex;gap:24px;flex-wrap:wrap;">
  <div><span style="font-size:11px;color:var(--text-3);">Total Qty</span><div style="font-size:20px;font-weight:700;">{{ number_format($totalQty) }}</div></div>
  <div><span style="font-size:11px;color:var(--text-3);">Stock value (cost)</span><div style="font-size:20px;font-weight:700;">QR {{ number_format($totalValue, 2) }}</div></div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead>
        <tr>
          <th>Location</th>
          <th>Product</th>
          <th>SKU</th>
          <th>Brand</th>
          <th>Category</th>
          <th style="text-align:right;">Qty</th>
          <th style="text-align:right;">Reserved</th>
          <th style="text-align:right;">Reorder</th>
          <th style="text-align:right;">Value (cost)</th>
        </tr>
      </thead>
      <tbody>
        @foreach($stocks as $r)
        @php $val = (int)$r->quantity * (float)($r->product?->purchase_price ?? 0); @endphp
        <tr>
          <td>{{ $r->branch?->name ?? '—' }}</td>
          <td>{{ $r->product?->name ?? '—' }}</td>
          <td style="font-family:monospace;font-size:12px;">{{ $r->product?->sku ?? '—' }}</td>
          <td>{{ $r->product?->brand?->name ?? '—' }}</td>
          <td>{{ $r->product?->category?->name ?? '—' }}</td>
          <td style="text-align:right;font-weight:700;">{{ $r->quantity }}</td>
          <td style="text-align:right;">{{ $r->reserved_quantity }}</td>
          <td style="text-align:right;">{{ $r->reorder_level }}</td>
          <td style="text-align:right;">{{ number_format($val, 2) }}</td>
        </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <th colspan="5">TOTAL</th>
          <th style="text-align:right;">{{ number_format($totalQty) }}</th>
          <th colspan="2"></th>
          <th style="text-align:right;">QR {{ number_format($totalValue, 2) }}</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
@endsection
