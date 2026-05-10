@extends('layouts.app')
@section('title','Purchase View')

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">Purchase {{ $purchase->purchase_no }}</div>
    <div class="page-sub">Invoice: {{ $purchase->invoice_no ?: '—' }}</div>
  </div>
  <div style="display:flex;gap:8px;">
    <button type="button" class="btn btn-primary" onclick="openPurchaseBarcodeModal({{ $purchase->id }})">🔖 Print Barcodes</button>
    <a href="{{ route('purchases.edit',$purchase) }}" class="btn btn-ghost">Edit</a>
    <a href="{{ route('purchases.index') }}" class="btn btn-ghost">Back</a>
  </div>
</div>

<div class="card card-pad" style="margin-bottom:12px;">
  <div><strong>Supplier:</strong> {{ $purchase->supplier?->name ?? '—' }}</div>
  <div><strong>Branch:</strong> {{ $purchase->branch?->name ?? '—' }}</div>
  <div><strong>Date:</strong> {{ optional($purchase->purchase_date)->format('d M Y') }}</div>
  <div><strong>Total:</strong> QR {{ number_format((float)($purchase->grand_total ?? $purchase->net_amount ?? 0),2) }}</div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table">
      <thead><tr><th>Product</th><th>Code</th><th style="text-align:right;">Qty</th><th style="text-align:right;">Rate</th><th style="text-align:right;">Amount</th></tr></thead>
      <tbody>
      @foreach($purchase->items as $it)
      <tr>
        <td>{{ $it->product?->name ?? '—' }}</td>
        <td>{{ $it->item_code ?? '—' }}</td>
        <td style="text-align:right;">{{ $it->quantity }}</td>
        <td style="text-align:right;">{{ number_format((float)$it->rate,2) }}</td>
        <td style="text-align:right;">{{ number_format((float)($it->line_total ?? $it->amount ?? (($it->quantity * $it->rate) - $it->discount_amount + $it->tax_amount)),2) }}</td>
      </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

@include('purchases.partials.barcode-modal')
