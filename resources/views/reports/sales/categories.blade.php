@extends('layouts.app')
@section('title', 'Sales Categories Report')

@push('styles')
<style>
  .category-report-sheet{background:#fff;padding:10px 4px;color:#111827;font-family:Arial,sans-serif;font-size:14px;overflow-x:auto;}
  .category-report-table{width:100%;min-width:980px;border-collapse:separate;border-spacing:3px 4px;}
  .category-report-table th,.category-report-table td{padding:7px 8px;border:1px solid #c3c3c3;border-radius:8px;white-space:nowrap;}
  .category-report-table th{background:#f3f4f6;font-size:14px;text-align:center;}
  .category-report-table td{background:#fff;font-size:14px;}
  .category-report-table td:not(:nth-child(2)){text-align:right;font-variant-numeric:tabular-nums;}
  .category-report-table td:first-child,.category-report-table td:nth-child(2){text-align:left;}
  .category-report-table tfoot td{background:#e5e7eb!important;font-weight:700;font-size:14px;}
  @media print{
    .category-report-no-print{display:none!important;}
    .category-report-sheet{padding:0;background:#fff;overflow:visible;}
    .category-report-table{min-width:0;border-spacing:2px;}
    .category-report-table th,.category-report-table td{padding:5px 6px;font-size:12px;border-radius:5px;}
    .category-report-table th{font-size:13px;}
    .category-report-table tfoot td{font-size:13px;}
    @page{size:A4 landscape;margin:8mm;}
  }
</style>
@endpush

@section('content')
<div class="page-header category-report-no-print">
  <div><div class="page-title">Sales Categories Report</div><div class="page-sub">Category-wise sales, cost, and profit analysis</div></div>
  <button onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
</div>

<div class="category-report-no-print">
  <x-report-filter-panel :branches="$branches" />
</div>

@php
  $money = fn ($value) => number_format((float) $value, 2);
  $qty = fn ($value) => number_format((float) $value, 1);
@endphp

<div class="category-report-sheet">
  <table class="category-report-table">
    <thead>
      <tr>
        <th>Paid</th>
        <th>Item</th>
        <th>Qty</th>
        <th>Amount</th>
        <th>Disc.</th>
        <th>Total</th>
        <th>Cost</th>
        <th>Profit</th>
        <th>%</th>
        <th>Avg.</th>
        <th>S. Avg.</th>
      </tr>
    </thead>
    <tbody>
      @forelse($categoryReport as $row)
      <tr>
        <td>{{ $periodLabel }}</td>
        <td>{{ $row->name }}</td>
        <td>{{ $qty($row->total_qty) }}</td>
        <td>{{ $money($row->gross_amount) }}</td>
        <td>{{ $money($row->discount) }}</td>
        <td>{{ $money($row->total_amount) }}</td>
        <td>{{ $money($row->cost) }}</td>
        <td>{{ $money($row->profit) }}</td>
        <td>{{ number_format($row->profit_percent, 1) }}</td>
        <td>{{ $money($row->average_profit) }}</td>
        <td>{{ $money($row->average_sale) }}</td>
      </tr>
      @empty
      <tr><td colspan="11" style="text-align:center;">No sales found for the selected filters.</td></tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <td></td>
        <td>TOTALS</td>
        <td>{{ $qty($categoryReport->sum('total_qty')) }}</td>
        <td>{{ $money($categoryReport->sum('gross_amount')) }}</td>
        <td>{{ $money($categoryReport->sum('discount')) }}</td>
        <td>{{ $money($categoryReport->sum('total_amount')) }}</td>
        <td>{{ $money($categoryReport->sum('cost')) }}</td>
        <td>{{ $money($categoryReport->sum('profit')) }}</td>
        @php
          $totalAmount = (float) $categoryReport->sum('total_amount');
          $totalProfit = (float) $categoryReport->sum('profit');
          $totalQty = (float) $categoryReport->sum('total_qty');
        @endphp
        <td>{{ number_format($totalAmount > 0 ? ($totalProfit / $totalAmount) * 100 : 0, 1) }}</td>
        <td>{{ $money($totalQty > 0 ? $totalProfit / $totalQty : 0) }}</td>
        <td>{{ $money($totalQty > 0 ? $totalAmount / $totalQty : 0) }}</td>
      </tr>
    </tfoot>
  </table>
</div>
@endsection
