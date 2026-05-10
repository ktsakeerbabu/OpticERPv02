@extends('layouts.app')
@section('title','Purchases')

@section('content')
<div class="page-header">
  <div><div class="page-title">📦 Purchases</div><div class="page-sub">Stock replenishment history</div></div>
  <a href="{{ route('purchases.create') }}" class="btn btn-primary">+ New Purchase</a>
</div>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Invoice #</th><th>Date</th><th>Supplier</th><th>Branch</th><th style="text-align:right;">Total</th><th>Actions</th></tr></thead>
      <tbody>
        @foreach($purchases as $p)
        <tr>
          <td class="cell-link">{{ $p->invoice_no ?: $p->purchase_no }}</td>
          <td>{{ \Carbon\Carbon::parse($p->purchase_date)->format('d M Y') }}</td>
          <td>{{ $p->supplier?->name ?? '—' }}</td>
          <td>{{ $p->branch?->name ?? '—' }}</td>
          <td style="text-align:right;font-weight:700;">QR {{ number_format((float)($p->grand_total ?? $p->net_amount ?? 0),2) }}</td>
          <td>
            <a class="btn btn-ghost btn-sm" href="{{ route('purchases.show',$p) }}">View</a>
            <a class="btn btn-ghost btn-sm" href="{{ route('purchases.edit',$p) }}">Edit</a>
            <button class="btn btn-ghost btn-sm" onclick="openPurchaseBarcodeModal({{ $p->id }})" title="Print Barcodes">🔖</button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="padding:16px;">{{ $purchases->links() }}</div>
</div>
@endsection

@include('purchases.partials.barcode-modal')
