@extends('layouts.app')
@section('title','Profit & Loss')
@section('content')
<div class="page-header">
  <div><div class="page-title">Profit &amp; Loss</div><div class="page-sub">Operational summary (sales, returns, purchases, expenses)</div></div>
  <button type="button" class="btn btn-ghost btn-sm" onclick="window.print()">Print</button>
</div>

<form method="get" class="card card-pad" style="margin-bottom:12px;display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;">
  <div class="field" style="margin:0;"><label>From</label><input type="date" name="from" value="{{ $from }}"></div>
  <div class="field" style="margin:0;"><label>To</label><input type="date" name="to" value="{{ $to }}"></div>
  <button type="submit" class="btn btn-primary">Run report</button>
</form>

<div class="card card-pad">
  <table class="erp-table" style="max-width:600px;">
    <tbody>
      <tr style="background:var(--bg);"><th colspan="2" style="text-align:left;padding:8px 12px;">REVENUE</th></tr>
      <tr><td>Gross sales</td><td style="text-align:right;font-weight:600;">QR {{ number_format($grossSales, 2) }}</td></tr>
      <tr><td>Less: Sales returns</td><td style="text-align:right;color:var(--c-red);">(QR {{ number_format($returns, 2) }})</td></tr>
      <tr style="border-top:2px solid var(--border);"><th>Net sales</th><th style="text-align:right;">QR {{ number_format($netSales, 2) }}</th></tr>
      
      <tr><td colspan="2" style="border:none;height:12px;"></td></tr>
      <tr style="background:var(--bg);"><th colspan="2" style="text-align:left;padding:8px 12px;">COST OF GOODS SOLD</th></tr>
      <tr><td>Estimated COGS (at purchase price)</td><td style="text-align:right;">(QR {{ number_format($cogs, 2) }})</td></tr>
      <tr style="border-top:2px solid var(--border);"><th>Gross profit</th><th style="text-align:right;">QR {{ number_format($grossProfit, 2) }}</th></tr>
      
      <tr><td colspan="2" style="border:none;height:12px;"></td></tr>
      <tr style="background:var(--bg);"><th colspan="2" style="text-align:left;padding:8px 12px;">OPERATING EXPENSES</th></tr>
      @forelse($expensesByAccount as $exp)
      <tr>
        <td>{{ $exp->account?->name ?? 'Uncategorized' }}</td>
        <td style="text-align:right;">(QR {{ number_format($exp->total, 2) }})</td>
      </tr>
      @empty
      <tr><td colspan="2" style="text-align:center;color:var(--text-3);font-size:12px;">No expenses recorded in this period.</td></tr>
      @endforelse
      <tr style="border-top:2px solid var(--border);"><th>Total expenses</th><th style="text-align:right;">(QR {{ number_format($totalExpenses, 2) }})</th></tr>
      
      <tr><td colspan="2" style="border:none;height:24px;"></td></tr>
      <tr style="background:var(--c-primary-l);"><th style="font-size:16px;">NET INCOME (EST.)</th><th style="text-align:right;font-size:16px;color:{{ $netIncome >= 0 ? 'var(--c-green)' : 'var(--c-red)' }};">QR {{ number_format($netIncome, 2) }}</th></tr>
    </tbody>
  </table>
  <p style="font-size:12px;color:var(--text-3);margin-top:24px;">* Figures are derived from recorded operational transactions. COGS is estimated based on the purchase price of items sold.</p>
</div>
@endsection
