@extends('layouts.app')
@section('title','Monthly Sales Report')
@section('content')
<div class="page-header">
  <div><div class="page-title">📆 Monthly Sales Report</div><div class="page-sub">{{ \Carbon\Carbon::create($year,$month,1)->format('F Y') }}</div></div>
  <button onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
</div>
<form method="get" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:flex-end;">
  <div class="field" style="margin-bottom:0;"><label>Month</label><select name="month">@foreach(range(1,12) as $m)<option value="{{ $m }}" {{ (int)$month==$m?'selected':'' }}>{{ \Carbon\Carbon::create(null,$m)->format('F') }}</option>@endforeach</select></div>
  <div class="field" style="margin-bottom:0;"><label>Year</label><select name="year">@foreach(range(now()->year,now()->year-3) as $y)<option value="{{ $y }}" {{ (int)$year==$y?'selected':'' }}>{{ $y }}</option>@endforeach</select></div>
  <button type="submit" class="btn btn-primary">Filter</button>
</form>
<div class="kpi-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:16px;">
  <div class="kpi-card" style="--kpi-color:var(--c-primary);--kpi-bg:var(--c-primary-l);"><div class="kpi-header"><div class="kpi-icon">🧾</div></div><div class="kpi-value">{{ $sales->count() }}</div><div class="kpi-label">Invoices</div></div>
  <div class="kpi-card" style="--kpi-color:var(--c-teal);--kpi-bg:var(--c-teal-l);"><div class="kpi-header"><div class="kpi-icon">💰</div></div><div class="kpi-value">QR {{ number_format($total,0) }}</div><div class="kpi-label">Total Revenue</div></div>
  <div class="kpi-card" style="--kpi-color:var(--c-red);--kpi-bg:var(--c-red-l);"><div class="kpi-header"><div class="kpi-icon">⏳</div></div><div class="kpi-value">QR {{ number_format($sales->sum('balance_amount'),0) }}</div><div class="kpi-label">Outstanding</div></div>
</div>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Date</th><th>Invoice #</th><th>Customer</th><th style="text-align:right;">Total</th><th>Payment</th><th style="text-align:right;">Balance</th></tr></thead>
      <tbody>
        @foreach($sales as $s)
        <tr>
          <td>{{ $s->invoice_date->format('d M') }}</td>
          <td><a href="{{ route('sales.orders.show', $s) }}" class="cell-link">{{ $s->invoice_no }}</a></td>
          <td>{{ $s->customer?->name ?? 'Walk-in' }}</td>
          <td style="text-align:right;font-weight:700;">QR {{ number_format($s->grand_total,2) }}</td>
          <td>@php $pc=match($s->payment_status){'paid'=>'badge-green','partial'=>'badge-orange',default=>'badge-red'}; @endphp<span class="badge {{ $pc }}">{{ ucfirst($s->payment_status) }}</span></td>
          <td style="text-align:right;color:{{ $s->balance_amount>0?'var(--c-red)':'var(--c-green)' }};">QR {{ number_format($s->balance_amount,2) }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
