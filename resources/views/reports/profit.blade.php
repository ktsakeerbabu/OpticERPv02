@extends('layouts.app')
@section('title','Profit Report')
@section('content')
<div class="page-header"><div><div class="page-title">💹 Profit Report</div><div class="page-sub">{{ \Carbon\Carbon::create($year,$month,1)->format('F Y') }}</div></div></div>
<form method="get" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:flex-end;">
  <div class="field" style="margin-bottom:0;"><label>Month</label><select name="month">@foreach(range(1,12) as $m)<option value="{{ $m }}" {{ (int)$month==$m?'selected':'' }}>{{ \Carbon\Carbon::create(null,$m)->format('F') }}</option>@endforeach</select></div>
  <div class="field" style="margin-bottom:0;"><label>Year</label><select name="year">@foreach(range(now()->year,now()->year-3) as $y)<option value="{{ $y }}" {{ (int)$year==$y?'selected':'' }}>{{ $y }}</option>@endforeach</select></div>
  <button type="submit" class="btn btn-primary">Calculate</button>
</form>
<div class="kpi-grid" style="grid-template-columns:repeat(4,1fr);">
  <div class="kpi-card" style="--kpi-color:var(--c-green);--kpi-bg:var(--c-green-l);"><div class="kpi-header"><div class="kpi-icon">💰</div></div><div class="kpi-value">QR {{ number_format($salesTotal,0) }}</div><div class="kpi-label">Total Sales</div></div>
  <div class="kpi-card" style="--kpi-color:var(--c-orange);--kpi-bg:var(--c-orange-l);"><div class="kpi-header"><div class="kpi-icon">📦</div></div><div class="kpi-value">QR {{ number_format($purchaseTotal,0) }}</div><div class="kpi-label">Purchases (COGS)</div></div>
  <div class="kpi-card" style="--kpi-color:var(--c-red);--kpi-bg:var(--c-red-l);"><div class="kpi-header"><div class="kpi-icon">📉</div></div><div class="kpi-value">QR {{ number_format($expenseTotal,0) }}</div><div class="kpi-label">Op. Expenses</div></div>
  <div class="kpi-card" style="--kpi-color:{{ $profit>=0?'var(--c-teal)':'var(--c-red)' }};--kpi-bg:{{ $profit>=0?'var(--c-teal-l)':'var(--c-red-l)' }};"><div class="kpi-header"><div class="kpi-icon">{{ $profit>=0?'📈':'📉' }}</div></div><div class="kpi-value">QR {{ number_format(abs($profit),0) }}</div><div class="kpi-label">Net {{ $profit>=0?'Profit':'Loss' }}</div></div>
</div>
@if($salesTotal > 0)
<div class="card card-pad" style="margin-top:16px;">
  <div class="section-title">Net Profit Margin</div>
  @php $margin=$salesTotal>0?($profit/$salesTotal)*100:0; @endphp
  <div style="display:flex;align-items:center;gap:12px;">
    <div class="progress-bar" style="flex:1;height:12px;"><div class="progress-fill" style="width:{{ min(100,max(0,$margin)) }}%;background:{{ $profit>=0?'linear-gradient(90deg,var(--c-teal),var(--c-green))':'var(--c-red)' }};"></div></div>
    <div style="font-family:var(--font-display);font-size:20px;font-weight:700;color:{{ $profit>=0?'var(--c-teal)':'var(--c-red)' }};">{{ number_format($margin,1) }}%</div>
  </div>
  <p style="font-size:12px;color:var(--text-3);margin-top:10px;">Net profit: Sales − Purchases − Operating Expenses.</p>
</div>
@endif
@endsection
