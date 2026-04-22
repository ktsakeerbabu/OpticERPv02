@extends('layouts.app')
@section('title','⚠️ Low Stock Report')
@section('content')
<div class="page-header">
  <div><div class="page-title">⚠️ Low Stock Report</div></div>
  <button onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
</div>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Branch</th><th>Product</th><th>SKU</th><th>Qty</th><th>Reorder Level</th></tr></thead>
      <tbody>
        @foreach($stocks as $r)
        <tr><td>{{ $r->branch?->name??'—' }}</td><td>{{ $r->product?->name??'—' }}</td><td>{{ $r->product?->sku??'—' }}</td><td>{{ $r->quantity }}</td><td>{{ $r->reorder_level }}</td></tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection