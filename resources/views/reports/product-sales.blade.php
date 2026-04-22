@extends('layouts.app')
@section('title','📊 Product Sales')
@section('content')
<div class="page-header">
  <div><div class="page-title">📊 Product Sales</div></div>
  <button onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
</div>
<form method="get" style="display:flex;gap:8px;margin-bottom:12px;align-items:flex-end;flex-wrap:wrap;">
  <div class="field" style="margin-bottom:0;"><label>From</label><input type="date" name="from" value="{{ $from ?? today()->toDateString() }}"></div>
  <div class="field" style="margin-bottom:0;"><label>To</label><input type="date" name="to" value="{{ $to ?? today()->toDateString() }}"></div>
  <button class="btn btn-primary" type="submit">Filter</button>
</form>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Product</th><th>SKU</th><th style="text-align:right;">Qty Sold</th><th style="text-align:right;">Qty Returned</th><th style="text-align:right;">Net Qty</th><th style="text-align:right;">Amount</th><th style="text-align:right;">Return Amount</th><th style="text-align:right;">Net Amount</th></tr></thead>
      <tbody>
        @foreach($rows as $r)
        <tr>
          <td>{{ $r->name }}</td>
          <td>{{ $r->sku }}</td>
          <td style="text-align:right;">{{ $r->qty }}</td>
          <td style="text-align:right;">{{ $r->return_qty }}</td>
          <td style="text-align:right;font-weight:700;">{{ $r->net_qty }}</td>
          <td style="text-align:right;">{{ number_format((float)$r->amount,2) }}</td>
          <td style="text-align:right;">{{ number_format((float)$r->return_amount,2) }}</td>
          <td style="text-align:right;font-weight:700;">{{ number_format((float)$r->net_amount,2) }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection