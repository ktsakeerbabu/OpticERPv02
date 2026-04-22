@extends('layouts.app')
@section('title','Vendor Balance')
@section('content')
<div class="page-header">
  <div><div class="page-title">Vendor Balance Report</div></div>
  <div style="display:flex;gap:8px;">
    <a href="{{ route('reports.vendor-balance.export', request()->all()) }}" class="btn btn-success btn-sm">Export Excel</a>
    <button type="button" class="btn btn-ghost btn-sm" onclick="window.print()">Print</button>
    <a href="{{ $waUrl ?: '#' }}" class="btn btn-success btn-sm {{ $waUrl ? '' : 'disabled' }}" @if(!$waUrl) onclick="return false;" @endif>Send WhatsApp</a>
  </div>
</div>

<div class="card card-pad" style="margin-bottom:12px;">
  <form method="get" action="{{ route('reports.vendor-balance') }}" style="display:grid;grid-template-columns:repeat(5,minmax(160px,1fr));gap:10px;">
    <div class="field" style="margin-bottom:0;">
      <label>Supplier</label>
      <select name="supplier_id" class="select2">
        <option value="">All Suppliers</option>
        @foreach($suppliers as $s)
          <option value="{{ $s->id }}" @selected((string)$supplierId === (string)$s->id)>{{ $s->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="field" style="margin-bottom:0;"><label>From Date</label><input type="date" name="from" value="{{ $from }}"></div>
    <div class="field" style="margin-bottom:0;"><label>To Date</label><input type="date" name="to" value="{{ $to }}"></div>
    <div class="field" style="margin-bottom:0;"><label>WhatsApp Number</label><input type="text" name="whatsapp_phone" value="{{ $whatsAppPhone }}" placeholder="e.g. 974xxxxxxxx"></div>
    <div class="field" style="margin-bottom:0;display:flex;align-items:flex-end;"><button class="btn btn-primary" type="submit">Filter</button></div>
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Vendor</th><th style="text-align:right;">Opening</th><th style="text-align:right;">Purchases</th><th style="text-align:right;">Payments</th><th style="text-align:right;">Balance</th></tr></thead>
      <tbody>
      @foreach($vendors as $v)
      <tr>
        <td>{{ $v->name }}</td>
        <td style="text-align:right;">{{ number_format((float)$v->opening_total,2) }}</td>
        <td style="text-align:right;">{{ number_format((float)$v->purchase_total,2) }}</td>
        <td style="text-align:right;">{{ number_format((float)$v->paid_total,2) }}</td>
        <td style="text-align:right;font-weight:700;">{{ number_format((float)$v->ledger_balance,2) }}</td>
      </tr>
      @endforeach
      </tbody>
      <tfoot>
      <tr>
        <th>TOTAL</th>
        <th style="text-align:right;">{{ number_format((float)$totals['opening'],2) }}</th>
        <th style="text-align:right;">{{ number_format((float)$totals['purchase'],2) }}</th>
        <th style="text-align:right;">{{ number_format((float)$totals['paid'],2) }}</th>
        <th style="text-align:right;">{{ number_format((float)$totals['balance'],2) }}</th>
      </tr>
      </tfoot>
    </table>
  </div>
</div>
@endsection
