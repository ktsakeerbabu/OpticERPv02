@extends('layouts.app')
@section('title','Vendor Ledger')
@section('content')
<div class="page-header"><div><div class="page-title">Vendor Ledger Report</div></div></div>
<div class="card card-pad" style="margin-bottom:12px;">
  <form method="get" action="{{ route('reports.vendor-ledger') }}" style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;align-items:end;">
    <div class="field" style="margin-bottom:0;">
      <label>Vendor</label>
      <select name="supplier_id" class="select2" required>
        <option value="">Select vendor</option>
        @foreach($suppliers as $s)
          <option value="{{ $s->id }}" @selected(optional($supplier)->id===$s->id)>{{ $s->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="field" style="margin-bottom:0;">
      <label>From Date</label>
      <input type="date" name="from" value="{{ $from }}">
    </div>
    <div class="field" style="margin-bottom:0;">
      <label>To Date</label>
      <input type="date" name="to" value="{{ $to }}">
    </div>
    <button class="btn btn-primary" type="submit">Load Ledger</button>
  </form>
</div>

@if($supplier)
<div class="card">
  <div class="table-wrap">
    <table class="erp-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Type</th>
          <th>Doc</th>
          <th style="text-align:right;">Debit (+)</th>
          <th style="text-align:right;">Credit (-)</th>
          <th style="text-align:right;">Running Balance</th>
        </tr>
      </thead>
      <tbody>
        <tr style="background:var(--bg);font-weight:600;">
          <td colspan="3">Opening Balance (as of {{ \Carbon\Carbon::parse($from)->format('d M Y') }})</td>
          <td style="text-align:right;">—</td>
          <td style="text-align:right;">—</td>
          <td style="text-align:right;">{{ number_format($openingBalance, 2) }}</td>
        </tr>
        @php $bal = $openingBalance; @endphp
        @foreach($entries as $e)
          @php $bal += ((float)$e['debit'] - (float)$e['credit']); @endphp
          <tr>
            <td>{{ \Carbon\Carbon::parse($e['date'])->format('d M Y') }}</td>
            <td>{{ $e['type'] }}</td>
            <td>{{ $e['doc'] }}</td>
            <td style="text-align:right;color:var(--c-red);">{{ $e['debit'] > 0 ? number_format((float)$e['debit'], 2) : '—' }}</td>
            <td style="text-align:right;color:var(--c-green);">{{ $e['credit'] > 0 ? number_format((float)$e['credit'], 2) : '—' }}</td>
            <td style="text-align:right;font-weight:700;">{{ number_format($bal, 2) }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr style="background:var(--surface-2);font-weight:700;">
          <td colspan="3">TOTAL MOVEMENTS & CLOSING</td>
          <td style="text-align:right;color:var(--c-red);">{{ number_format($entries->sum('debit'), 2) }}</td>
          <td style="text-align:right;color:var(--c-green);">{{ number_format($entries->sum('credit'), 2) }}</td>
          <td style="text-align:right;font-size:15px;">{{ number_format($bal, 2) }}</td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
@endif
@endsection
