@extends('layouts.app')
@section('title','Stock Report')

@section('content')
<div class="page-header">
  <div><div class="page-title">Stock Report</div><div class="page-sub">Opening / Purchase / Sales / Balance</div></div>
  <div style="display:flex;gap:8px;">
    <a class="btn btn-success btn-sm" href="{{ route('reports.stock-detailed.export', request()->all()) }}">Export Excel</a>
    <button type="button" class="btn btn-ghost btn-sm" onclick="window.print()">Print</button>
  </div>
</div>

<div class="card card-pad" style="margin-bottom:12px;">
  <form method="get" action="{{ route('reports.stock-detailed') }}" id="filterForm">
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-bottom:15px;">
        <div class="field" style="margin-bottom:0;">
            <label>As of Date</label>
            <input type="date" name="to" value="{{ $to }}">
        </div>
        <div class="field" style="margin-bottom:0;">
            <label>Location (Branch)</label>
            <select name="branch_id" class="select2">
                <option value="">All Locations</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" @selected((string)$branchId === (string)$b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field" style="margin-bottom:0;">
            <label>From Date (For Period Movements)</label>
            <input type="date" name="from" value="{{ $from }}">
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-bottom:15px;">
        <div class="field" style="margin-bottom:0;">
            <label style="display:flex;justify-content:space-between;">
                Brand
                <span class="select-all" data-target="brand_ids" style="color:var(--c-primary);cursor:pointer;font-size:10px;">Select All</span>
            </label>
            <select name="brand_ids[]" id="brand_ids" class="select2" multiple>
                @foreach($brands as $br)
                    <option value="{{ $br->id }}" @selected(in_array($br->id, $brandIds))>{{ $br->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field" style="margin-bottom:0;">
            <label style="display:flex;justify-content:space-between;">
                Category
                <span class="select-all" data-target="category_ids" style="color:var(--c-primary);cursor:pointer;font-size:10px;">Select All</span>
            </label>
            <select name="category_ids[]" id="category_ids" class="select2" multiple>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(in_array($c->id, $categoryIds))>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field" style="margin-bottom:0;">
            <label style="display:flex;justify-content:space-between;">
                Supplier
                <span class="select-all" data-target="supplier_ids" style="color:var(--c-primary);cursor:pointer;font-size:10px;">Select All</span>
            </label>
            <select name="supplier_ids[]" id="supplier_ids" class="select2" multiple>
                @foreach($suppliers as $s)
                    <option value="{{ $s->id }}" @selected(in_array($s->id, $supplierIds))>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:10px;">
        <a href="{{ route('reports.stock-detailed') }}" class="btn btn-ghost">Reset</a>
        <button class="btn btn-primary" type="submit">Search / Apply Filters</button>
    </div>
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead>
        <tr>
          <th>Item#</th>
          <th>Barcode</th>
          <th>Item Name</th>
          <th>Brand</th>
          <th style="text-align:right;">Opening</th>
          <th style="text-align:right;">Purchase</th>
          <th style="text-align:right;">Trf.In</th>
          <th style="text-align:right;">Trf.Out</th>
          <th style="text-align:right;">Sales</th>
          <th style="text-align:right;">S.Return</th>
          <th style="text-align:right;">Issued</th>
          <th style="text-align:right;">Adj.</th>
          <th style="text-align:right;">On DO</th>
          <th style="text-align:right;">On SO</th>
          <th style="text-align:right;">Balance</th>
        </tr>
      </thead>
      <tbody>
        @foreach($rows as $row)
        <tr>
          <td>{{ $row['id'] }}</td>
          <td style="font-family:monospace;font-size:12px;">{{ $row['barcode'] }}</td>
          <td style="font-weight:600;">{{ $row['product_name'] }}</td>
          <td>{{ $row['brand_name'] }}</td>
          <td style="text-align:right;">{{ number_format($row['opening']) }}</td>
          <td style="text-align:right;">{{ number_format($row['purchase']) }}</td>
          <td style="text-align:right;color:var(--c-teal);">{{ number_format($row['transfer_in']) }}</td>
          <td style="text-align:right;color:var(--c-orange);">{{ number_format($row['transfer_out']) }}</td>
          <td style="text-align:right;">{{ number_format($row['sales']) }}</td>
          <td style="text-align:right;color:var(--c-green);">{{ number_format($row['sales_return']) }}</td>
          <td style="text-align:right;">{{ number_format($row['issued']) }}</td>
          <td style="text-align:right;">{{ number_format($row['adjustment']) }}</td>
          <td style="text-align:right;color:var(--c-purple);">{{ number_format($row['on_do']) }}</td>
          <td style="text-align:right;color:var(--c-primary);">{{ number_format($row['on_so']) }}</td>
          <td style="text-align:right;font-weight:700;background:var(--bg);">{{ number_format($row['balance']) }}</td>
        </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr style="background:var(--surface-2);font-weight:700;">
          <th colspan="4">TOTAL</th>
          <th style="text-align:right;">{{ number_format(collect($rows)->sum('opening')) }}</th>
          <th style="text-align:right;">{{ number_format(collect($rows)->sum('purchase')) }}</th>
          <th style="text-align:right;">{{ number_format(collect($rows)->sum('transfer_in')) }}</th>
          <th style="text-align:right;">{{ number_format(collect($rows)->sum('transfer_out')) }}</th>
          <th style="text-align:right;">{{ number_format(collect($rows)->sum('sales')) }}</th>
          <th style="text-align:right;">{{ number_format(collect($rows)->sum('sales_return')) }}</th>
          <th style="text-align:right;">{{ number_format(collect($rows)->sum('issued')) }}</th>
          <th style="text-align:right;">{{ number_format(collect($rows)->sum('adjustment')) }}</th>
          <th style="text-align:right;">{{ number_format(collect($rows)->sum('on_do')) }}</th>
          <th style="text-align:right;">{{ number_format(collect($rows)->sum('on_so')) }}</th>
          <th style="text-align:right;font-size:15px;">{{ number_format(collect($rows)->sum('balance')) }}</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select...",
        allowClear: true
    });

    $('.select-all').on('click', function() {
        const target = $(this).data('target');
        const select = $('#' + target);
        select.find('option').prop('selected', true);
        select.trigger('change');
    });
});
</script>
@endpush
@endsection
