@extends('layouts.app')
@section('title','Daily Detailed Sales Report')

@push('styles')
<style>
  .daily-detail-sheet{max-width:1100px;margin:0 auto;background:#fff;color:#111827;font-family:Arial,sans-serif;font-size:12px;}
  .daily-detail-head{text-align:center;padding:8px 0 10px;border-bottom:2px solid #111;}
  .daily-detail-head h1{font-size:22px;margin:0 0 4px;}
  .daily-detail-head div{font-size:14px;}
  .transaction-block{border:1px solid #555;border-bottom:0;page-break-inside:avoid;}
  .transaction-block:last-child{border-bottom:1px solid #555;}
  .transaction-row,.transaction-item,.transaction-footer,.payment-row{display:grid;grid-template-columns:52px 58px 58px 58px 70px minmax(160px,1fr) 52px 85px 55px 70px 85px;border-bottom:1px solid #999;align-items:center;}
  .transaction-row>div,.transaction-item>div,.transaction-footer>div,.payment-row>div{padding:4px 5px;border-right:1px solid #999;min-height:24px;}
  .transaction-row{font-weight:700;background:#f3f3df;}
  .transaction-row>div:last-child,.transaction-item>div:last-child,.transaction-footer>div:last-child,.payment-row>div:last-child{border-right:0;}
  .transaction-item{background:#fff;}
  .transaction-footer{grid-template-columns:repeat(11,1fr);background:#f2f2f8;}
  .transaction-footer .span-assignee{grid-column:1 / 8;}
  .transaction-footer .total-label{grid-column:8 / 11;text-align:right;font-weight:700;}
  .transaction-footer .total-value{font-weight:700;}
  .payment-row{grid-template-columns:1fr 120px;background:#f3f3df;font-weight:700;}
  .payment-row>div:last-child{text-align:right;}
  .daily-detail-bottom{display:grid;grid-template-columns:1.5fr 1fr;gap:12px;margin-top:14px;page-break-inside:avoid;}
  .detail-box{border:1px solid #555;}
  .detail-box h3{font-size:14px;text-align:center;margin:0;padding:5px;background:#f0f0f0;border-bottom:1px solid #555;}
  .detail-table{width:100%;border-collapse:collapse;}
  .detail-table th,.detail-table td{border:1px solid #999;padding:4px 6px;}
  .detail-table th{background:#f0f0f0;text-align:left;}
  .detail-table th:not(:first-child),.detail-table td:not(:first-child){text-align:right;}
  .detail-total{font-weight:700;background:#dfffe1;}
  @media print{
    .daily-detail-no-print{display:none!important;}
    .daily-detail-sheet{max-width:none;font-size:10px;}
    .daily-detail-head h1{font-size:18px;}
    .daily-detail-head div{font-size:11px;}
    .transaction-row,.transaction-item,.transaction-footer,.payment-row{grid-template-columns:40px 45px 45px 45px 55px minmax(140px,1fr) 38px 65px 42px 55px 65px;}
    .transaction-row>div,.transaction-item>div,.transaction-footer>div,.payment-row>div{padding:3px;min-height:19px;}
    .daily-detail-bottom{gap:8px;margin-top:8px;}
    .detail-box h3{font-size:11px;}
    .detail-table th,.detail-table td{padding:3px 4px;}
    @page{size:A4 landscape;margin:8mm;}
  }
</style>
@endpush

@section('content')
<div class="page-header daily-detail-no-print">
  <div><div class="page-title">Daily Detailed Sales Report</div><div class="page-sub">Transaction, item, collection, and salesperson details</div></div>
  <button type="button" onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
</div>

<form method="get" action="{{ route('reports.sales.daily-details') }}" class="card card-pad daily-detail-no-print" style="margin-bottom:14px;">
  <div style="display:grid;grid-template-columns:repeat(4,minmax(150px,1fr));gap:12px;align-items:end;">
    <div class="field" style="margin:0;"><label>From Date</label><input type="date" name="from" value="{{ $from }}"></div>
    <div class="field" style="margin:0;"><label>To Date</label><input type="date" name="to" value="{{ $to }}"></div>
    <div class="field" style="margin:0;"><label>Location</label><select name="branch_id"><option value="">All Locations</option>@foreach($branches as $branch)<option value="{{ $branch->id }}" @selected((string)$branchId === (string)$branch->id)>{{ $branch->code ? $branch->code . ':' : '' }}{{ $branch->name }}</option>@endforeach</select></div>
    <div class="field" style="margin:0;"><label>Counter</label><select name="counter"><option value="">All Counters</option>@foreach($counters as $availableCounter)<option value="{{ $availableCounter }}" @selected($counter === $availableCounter)>{{ $availableCounter }}</option>@endforeach</select></div>
  </div>
  <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;"><a href="{{ route('reports.sales.daily-details') }}" class="btn btn-ghost">Reset</a><button class="btn btn-primary" type="submit">Apply Filters</button></div>
</form>

@php
  $companyName = \App\Models\Setting::get('company.name_en', '');
  $location = $branchId ? optional($branches->firstWhere('id', (int)$branchId))->name : 'All Locations';
  $money = fn ($value) => number_format((float)$value, 2);
@endphp

<div class="daily-detail-sheet">
  <div class="daily-detail-head">
    @if($companyName)<h1>{{ $companyName }}</h1>@endif
    <div>Daily Detailed Sales Report</div>
    <div>{{ $location }} &nbsp;|&nbsp; Counter: {{ $counter ?: 'All' }} &nbsp;|&nbsp; {{ $from }} - {{ $to }}</div>
  </div>

  @forelse($sales as $sale)
    <div class="transaction-block">
      <div class="transaction-row">
        <div># {{ $sale->id }}</div><div>{{ $sale->created_at?->format('H:i') }}</div><div>—</div><div>{{ $sale->invoice_no }}</div><div>{{ $sale->order_type === 'sales_order' ? 'Order' : 'POS' }}</div><div>{{ $sale->customer?->name ?? 'Walk-in' }}</div><div>{{ number_format($sale->total_quantity, 0) }}</div><div>{{ $money($sale->gross_amount ?: $sale->grand_total) }}</div><div>—</div><div>{{ $money($sale->grand_total) }}</div>
      </div>
      @foreach($sale->items as $item)
        <div class="transaction-item">
          <div style="grid-column:1 / 7;">{{ $item->product?->name ?? 'Unknown Item' }}</div><div>{{ number_format($item->quantity, 2) }}</div><div>{{ $money($item->unit_price) }}</div><div>{{ $money($item->discount_percent) }}</div><div>{{ $money($item->discount_amount) }}</div><div>{{ $money($item->line_total) }}</div>
        </div>
      @endforeach
      <div class="transaction-footer"><div class="span-assignee">Ass.: {{ $sale->prescribed_by ?: '—' }} &nbsp;&nbsp; SP: {{ $sale->employee?->name ?: '—' }}</div><div class="total-label">Total</div><div class="total-value">{{ $money($sale->grand_total) }}</div></div>
      @php $salePayment = $sale->by_cash > 0 ? 'Cash' : ($sale->by_card > 0 ? 'Card' : ($sale->by_insurance > 0 ? 'Insurance' : ($sale->by_bank > 0 ? 'Bank' : ($sale->by_gift > 0 ? 'Gift Card' : 'Credit')))); @endphp
      <div class="payment-row"><div>{{ $salePayment }} (QAR) ({{ $sale->invoice_no }})</div><div>{{ $money($sale->amount_paid) }}</div></div>
    </div>
  @empty
    <div style="padding:30px;text-align:center;border:1px solid #555;">No sales found for the selected filters.</div>
  @endforelse

  <div class="daily-detail-bottom">
    <div>
      <div class="detail-box"><h3>Total Sales / Credit per Item</h3><table class="detail-table"><thead><tr><th>Item</th><th>Qty</th><th>Amount</th><th>Discount</th><th>Total</th></tr></thead><tbody>@foreach($itemSummary as $item)<tr><td>{{ $item['name'] }}</td><td>{{ number_format($item['qty'],2) }}</td><td>{{ $money($item['amount']) }}</td><td>{{ $money($item['discount']) }}</td><td>{{ $money($item['total']) }}</td></tr>@endforeach<tr class="detail-total"><td># Transactions: {{ $totals['transactions'] }}</td><td>{{ number_format($totals['qty'],2) }}</td><td>{{ $money($totals['sales']) }}</td><td>{{ $money($totals['discount']) }}</td><td>{{ $money($totals['total']) }}</td></tr></tbody></table></div>
      <div class="detail-box" style="margin-top:10px;"><h3>Salesperson</h3><table class="detail-table"><thead><tr><th>Salesperson</th><th>Sales</th><th>Comm. Base</th></tr></thead><tbody>@foreach($salespeople as $person)<tr><td>{{ $person['name'] }}</td><td>{{ $money($person['sales']) }}</td><td>{{ $money($person['sales']) }}</td></tr>@endforeach<tr class="detail-total"><td>TOTAL</td><td>{{ $money($totals['total']) }}</td><td>{{ $money($totals['total']) }}</td></tr></tbody></table></div>
    </div>
    <div class="detail-box"><h3>Collections (QAR)</h3><table class="detail-table"><tbody>@foreach($payments as $label => $amount)<tr><th>{{ $label }}</th><td>{{ $money($amount) }}</td></tr>@endforeach<tr class="detail-total"><th>Paid</th><td>{{ $money($totals['paid']) }}</td></tr><tr><th>Balance</th><td>{{ $money($totals['balance']) }}</td></tr></tbody></table><div style="height:70px;padding:10px;border-top:1px solid #555;">Notes:</div></div>
  </div>
</div>
@endsection
