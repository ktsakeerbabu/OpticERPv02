@extends('layouts.app')
@section('title','Daily Sales Report')
@section('content')
<div class="page-header">
  <div><div class="page-title">📅 Daily Sales Report</div><div class="page-sub">{{ $date->format('d F Y') }}</div></div>
  <div style="display:flex;gap:8px;">
    <button onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
  </div>
</div>

<form method="get" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:flex-end;">
  <div class="field" style="margin-bottom:0;">
    <label>Date</label>
    <input type="date" name="date" value="{{ request('date', today()->toDateString()) }}">
  </div>
  <button type="submit" class="btn btn-primary">Filter</button>
</form>

<div class="kpi-grid" style="grid-template-columns:repeat(4,1fr);">
  <div class="kpi-card" style="--kpi-color:var(--c-primary);--kpi-bg:var(--c-primary-l);">
    <div class="kpi-header"><div class="kpi-icon">🧾</div></div>
    <div class="kpi-value">{{ $sales->count() }}</div>
    <div class="kpi-label">Invoices</div>
  </div>
  <div class="kpi-card" style="--kpi-color:var(--c-teal);--kpi-bg:var(--c-teal-l);">
    <div class="kpi-header"><div class="kpi-icon">💰</div></div>
    <div class="kpi-value">QR {{ number_format($total, 0) }}</div>
    <div class="kpi-label">Net Sales</div>
  </div>
  <div class="kpi-card" style="--kpi-color:var(--c-orange);--kpi-bg:var(--c-orange-l);">
    <div class="kpi-header"><div class="kpi-icon">↩</div></div>
    <div class="kpi-value">QR {{ number_format($returnTotal ?? 0, 0) }}</div>
    <div class="kpi-label">Returns</div>
  </div>
  <div class="kpi-card" style="--kpi-color:var(--c-red);--kpi-bg:var(--c-red-l);">
    <div class="kpi-header"><div class="kpi-icon">⏳</div></div>
    <div class="kpi-value">QR {{ number_format($sales->sum('balance_amount'), 0) }}</div>
    <div class="kpi-label">Outstanding</div>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Invoice #</th><th>Customer</th><th style="text-align:right;">Qty</th><th style="text-align:right;">Returned Qty</th><th>Payment</th><th>Job Status</th><th style="text-align:right;">Net Total</th><th style="text-align:right;">Balance</th></tr></thead>
      <tbody>
        @foreach($sales as $s)
        <tr>
          <td><a href="{{ route('sales.orders.show', $s) }}" class="cell-link">{{ $s->invoice_no }}</a></td>
          <td>{{ $s->customer?->name ?? 'Walk-in' }}</td>
          <td style="text-align:right;">{{ $s->net_qty }}</td>
          <td style="text-align:right;">{{ $s->returned_qty }}</td>
          <td>@php $pc=match($s->payment_status){'paid'=>'badge-green','partial'=>'badge-orange',default=>'badge-red'}; @endphp<span class="badge {{ $pc }}">{{ ucfirst($s->payment_status) }}</span></td>
          <td>{{ ucwords(str_replace('_',' ',$s->job_status??'—')) }}</td>
          <td style="text-align:right;font-weight:700;">QR {{ number_format($s->net_total,2) }}</td>
          <td style="text-align:right;color:{{ $s->balance_amount>0?'var(--c-red)':'var(--c-green)' }};font-weight:600;">QR {{ number_format($s->balance_amount,2) }}</td>
        </tr>
        @endforeach
      </tbody>
      <tfoot><tr><th colspan="6">TOTAL</th><th style="text-align:right;">QR {{ number_format($total,2) }}</th><th style="text-align:right;">QR {{ number_format($sales->sum('balance_amount'),2) }}</th></tr></tfoot>
    </table>
  </div>
</div>
@endsection
