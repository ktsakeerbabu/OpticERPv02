@extends('layouts.app')
@section('title','Balance Sheet')
@section('content')
<div class="page-header">
  <div><div class="page-title">Balance Sheet</div><div class="page-sub">Simplified position (inventory, receivables, payables)</div></div>
  <button type="button" class="btn btn-ghost btn-sm" onclick="window.print()">Print</button>
</div>

<form method="get" class="card card-pad" style="margin-bottom:12px;display:flex;gap:10px;align-items:flex-end;">
  <div class="field" style="margin:0;"><label>As of</label><input type="date" name="as_of" value="{{ $asOf }}"></div>
  <button type="submit" class="btn btn-primary">Run report</button>
</form>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;" class="bs-grid">
  <div class="card card-pad">
    <div class="section-title">Assets</div>
    <table class="erp-table">
      <tbody>
        <tr><td>Inventory (qty × purchase price)</td><td style="text-align:right;">QR {{ number_format($inventoryValue, 2) }}</td></tr>
        <tr><td>Accounts receivable (unpaid invoices)</td><td style="text-align:right;">QR {{ number_format($accountsReceivable, 2) }}</td></tr>
        <tr><td>Estimated Cash/Bank balance</td><td style="text-align:right;">QR {{ number_format($estimatedCash, 2) }}</td></tr>
        <tr style="border-top:2px solid var(--border); background:var(--bg);"><th>Total assets</th><th style="text-align:right;">QR {{ number_format($totalAssets, 2) }}</th></tr>
      </tbody>
    </table>
  </div>
  <div class="card card-pad">
    <div class="section-title">Liabilities &amp; equity</div>
    <table class="erp-table">
      <tbody>
        <tr><td>Accounts payable (supplier balances)</td><td style="text-align:right;">QR {{ number_format($accountsPayable, 2) }}</td></tr>
        <tr style="border-top:2px solid var(--border); background:var(--bg);"><th>Total liabilities</th><th style="text-align:right;">QR {{ number_format($totalLiabilities, 2) }}</th></tr>
        <tr><td colspan="2" style="border:none;height:12px;"></td></tr>
        <tr style="background:var(--c-primary-l);"><th style="font-size:16px;">Equity (assets − liabilities)</th><th style="text-align:right;font-size:16px;">QR {{ number_format($equity, 2) }}</th></tr>
      </tbody>
    </table>
  </div>
</div>
<p style="font-size:12px;color:var(--text-3);margin-top:24px;">* Figures are a management snapshot. Cash balance is estimated based on all recorded Sales payments, Purchase payments, and Expenses.</p>
@push('styles')
<style>@media(max-width:800px){.bs-grid{grid-template-columns:1fr!important;}}</style>
@endpush
@endsection
