@extends('layouts.app')
@section('title','Purchase Report')
@section('content')
<div class="page-header"><div><div class="page-title">📦 Purchase Report</div></div><button onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button></div>
<form method="get" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:flex-end;">
  <div class="field" style="margin-bottom:0;"><label>From</label><input type="date" name="from" value="{{ $from }}"></div>
  <div class="field" style="margin-bottom:0;"><label>To</label><input type="date" name="to" value="{{ $to }}"></div>
  <button type="submit" class="btn btn-primary">Filter</button>
</form>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Date</th><th>Invoice #</th><th>Supplier</th><th>Branch</th><th style="text-align:right;">Total</th></tr></thead>
      <tbody>
        @foreach($purchases as $p)
        <tr>
          <td>{{ \Carbon\Carbon::parse($p->purchase_date)->format('d M Y') }}</td>
          <td style="font-weight:600;">{{ $p->invoice_no ?: $p->purchase_no }}</td>
          <td>{{ $p->supplier?->name }}</td>
          <td>{{ $p->branch?->name }}</td>
          <td style="text-align:right;font-weight:700;">QR {{ number_format((float)($p->grand_total ?? $p->net_amount ?? 0),2) }}</td>
        </tr>
        @endforeach
      </tbody>
      <tfoot><tr><th colspan="4">TOTAL ({{ $purchases->count() }} records)</th><th style="text-align:right;">QR {{ number_format($total,2) }}</th></tr></tfoot>
    </table>
  </div>
</div>
@endsection
