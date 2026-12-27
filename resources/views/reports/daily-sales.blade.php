@extends('layouts.app')
@section('title','Daily Sales Summary Report')

@push('styles')
<style>
  .daily-report-sheet{max-width:780px;margin:0 auto;background:#fff;color:#111827;padding:20px 24px;font-family:Arial,sans-serif;font-size:14px;}
  .daily-report-header{text-align:center;margin-bottom:8px;}
  .daily-report-company{font-size:24px;font-weight:800;line-height:1.15;}
  .daily-report-title{font-size:19px;margin-top:8px;}
  .daily-report-meta{font-size:17px;margin-top:8px;}
  .daily-report-table{width:100%;border-collapse:collapse;table-layout:fixed;}
  .daily-report-table th,.daily-report-table td{padding:4px 2px;text-align:left;vertical-align:middle;}
  .daily-report-table th:last-child,.daily-report-table td:last-child{text-align:right;width:31%;}
  .daily-report-table thead th{border-bottom:2px solid #374151;font-size:16px;padding-top:0;padding-bottom:4px;}
  .daily-report-table .section-row td{font-weight:800;font-size:16px;padding-top:13px;padding-bottom:3px;}
  .daily-report-table .net-row td{font-weight:800;padding-top:6px;}
  .daily-report-table .collection-total td{font-weight:800;background:#b7ffbd;padding-top:5px;padding-bottom:5px;}
  .daily-report-amount{font-variant-numeric:tabular-nums;}
  @media print{
    .daily-report-no-print{display:none!important;}
    .daily-report-sheet{max-width:none;padding:0;color:#000;}
    .daily-report-company{font-size:22px;}
    .daily-report-title{font-size:17px;}
    .daily-report-meta{font-size:15px;}
    .daily-report-table th,.daily-report-table td{padding:3px 2px;}
    .daily-report-table thead th,.daily-report-table .section-row td{font-size:14px;}
    @page{size:A4;margin:12mm;}
  }
</style>
@endpush

@section('content')
<div class="page-header daily-report-no-print">
  <div><div class="page-title">📅 Daily Sales Summary</div><div class="page-sub">Sales and collection summary</div></div>
  <button onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
</div>

<form method="get" class="daily-report-no-print" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:flex-end;">
  <div class="field" style="margin-bottom:0;">
    <label>Date</label>
    <input type="date" name="date" value="{{ $date->toDateString() }}">
  </div>
  <div class="field" style="margin-bottom:0;min-width:180px;">
    <label>Location</label>
    <select name="branch_id">
      <option value="">All Locations</option>
      @foreach($branches as $branch)
        <option value="{{ $branch->id }}" @selected((string) $branchId === (string) $branch->id)>{{ $branch->code ? $branch->code . ':' : '' }}{{ $branch->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="field" style="margin-bottom:0;min-width:150px;">
    <label>Counter</label>
    <select name="counter">
      <option value="">All Counters</option>
      @foreach($counters as $availableCounter)
        <option value="{{ $availableCounter }}" @selected($counter === $availableCounter)>{{ $availableCounter }}</option>
      @endforeach
    </select>
  </div>
  <button type="submit" class="btn btn-primary">Filter</button>
</form>

@php
  $companyName = \App\Models\Setting::get('company.name_en', '');
  $locationLabel = $selectedBranch
      ? (($selectedBranch->code ? $selectedBranch->code . ':' : '') . $selectedBranch->name)
      : 'All';
  $money = fn ($value) => number_format((float) $value, 2);
@endphp

<div class="daily-report-sheet">
  <div class="daily-report-header">
    @if($companyName)<div class="daily-report-company">{{ $companyName }}</div>@endif
    <div class="daily-report-title">Sales Summary Report</div>
    <div class="daily-report-meta">Location: {{ $locationLabel }}&nbsp;&nbsp; Counter: {{ $counter ?: 'All' }} From {{ $date->format('d/m/Y') }} To {{ $date->format('d/m/Y') }}</div>
  </div>

  <table class="daily-report-table">
    <thead><tr><th>Particulars</th><th>Amount</th></tr></thead>
    <tbody>
      <tr class="section-row"><td colspan="2">Sales and Advance:</td></tr>
      <tr><td>Total Sales</td><td class="daily-report-amount">{{ $money($summary['total_sales']) }}</td></tr>
      <tr><td>Total Charges</td><td class="daily-report-amount">{{ $money($summary['total_charges']) }}</td></tr>
      <tr><td>Total Discount</td><td class="daily-report-amount">{{ $money($summary['total_discount']) }}</td></tr>
      <tr><td>Total Tax Amount</td><td class="daily-report-amount">{{ $money($summary['total_tax']) }}</td></tr>
      <tr><td>Total Other Tax</td><td class="daily-report-amount">{{ $money($summary['total_other_tax']) }}</td></tr>
      <tr><td>Total Sales Return/Replace</td><td class="daily-report-amount">{{ $money($summary['sales_return']) }}</td></tr>
      <tr><td>Total Advance Received</td><td class="daily-report-amount">{{ $money($summary['advance_received']) }}</td></tr>
      <tr><td>Total Advance Adjusted</td><td class="daily-report-amount">{{ $money($summary['advance_adjusted']) }}</td></tr>
      <tr><td>Total Advance Return</td><td class="daily-report-amount">{{ $money($summary['advance_return']) }}</td></tr>
      <tr class="net-row"><td style="text-align:right;">Net Total :</td><td class="daily-report-amount">{{ $money($summary['net_total']) }}</td></tr>

      <tr class="section-row"><td colspan="2">Collection Part:</td></tr>
      <tr><td>By Cash</td><td class="daily-report-amount">{{ $money($summary['cash']) }}</td></tr>
      <tr><td>By F.Cur</td><td class="daily-report-amount">{{ $money($summary['foreign_currency']) }}</td></tr>
      <tr><td>By C.C</td><td class="daily-report-amount">{{ $money($summary['card']) }}</td></tr>
      <tr><td>By C.C Other</td><td class="daily-report-amount">{{ $money($summary['card_other']) }}</td></tr>
      <tr><td>By Chq</td><td class="daily-report-amount">{{ $money($summary['cheque']) }}</td></tr>
      <tr><td>By Credit</td><td class="daily-report-amount">{{ $money($summary['credit']) }}</td></tr>
      <tr><td>By Gift Card</td><td class="daily-report-amount">{{ $money($summary['gift_card']) }}</td></tr>
      <tr><td>By Insurance</td><td class="daily-report-amount">{{ $money($summary['insurance']) }}</td></tr>
      <tr class="collection-total"><td style="text-align:right;">Net Total:</td><td class="daily-report-amount">{{ $money($summary['collection_total']) }}</td></tr>
    </tbody>
  </table>
</div>
@endsection
