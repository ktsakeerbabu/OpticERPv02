@extends('layouts.app')
@section('title','Stock Report')

@push('styles')
<style>
  .stock-columns-field .select2-container{width:100%!important;}
  .stock-columns-field .select2-selection--multiple{min-height:44px!important;padding:4px 6px!important;display:flex;align-items:flex-start;}
  .stock-columns-field .select2-selection__rendered{display:flex!important;flex-wrap:wrap;gap:4px;padding:0!important;margin:0!important;}
  .stock-columns-field .select2-selection__choice{float:none!important;margin:0!important;padding:3px 7px!important;font-size:12px;line-height:18px;}
  .stock-columns-field .select2-search--inline{float:none!important;margin:0!important;}
</style>
@endpush

@section('content')
<div class="page-header">
  <div><div class="page-title">Stock Summary Report</div><div class="page-sub">Opening / Purchase / Sales / Balance</div></div>
  <div style="display:flex;gap:8px;">
    <a class="btn btn-success btn-sm" href="{{ route('reports.stock-detailed.export', request()->all()) }}">Export Excel</a>
    <button type="button" class="btn btn-ghost btn-sm" onclick="window.print()">Print</button>
  </div>
</div>

<div class="card card-pad" style="margin-bottom:12px;">
  <form method="get" action="{{ route('reports.stock-detailed') }}" id="filterForm">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:15px;margin-bottom:15px;">
        <div class="field" style="margin-bottom:0;">
            <label>Date Range</label>
            <select onchange="setStockDates(this.value)">
                <option value="custom">Custom</option>
                <option value="today" @selected($from === $to && $to === today()->toDateString())>Today</option>
                <option value="month">This Month</option>
            </select>
        </div>
        <div class="field" style="margin-bottom:0;">
            <label>From Date</label>
            <input id="stock-from" type="date" name="from" value="{{ $from }}">
        </div>
        <div class="field" style="margin-bottom:0;">
            <label>To Date</label>
            <input id="stock-to" type="date" name="to" value="{{ $to }}">
        </div>
        <div class="field" style="margin-bottom:0;">
            <label>Location</label>
            <select name="branch_id" class="select2">
                <option value="">All Locations</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" @selected((string)$branchId === (string)$b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:15px;margin-bottom:15px;">
        <div class="field" style="margin-bottom:0;">
            <label>Item Name / SKU / Barcode</label>
            <input type="text" name="product_name" value="{{ $productName }}" placeholder="Search item">
        </div>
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
        <div class="field" style="margin-bottom:0;">
            <label>Quantity</label>
            <select name="quantity_filter">
                <option value="all" @selected($quantityFilter === 'all')>All Quantity</option>
                <option value="in_stock" @selected($quantityFilter === 'in_stock')>In Stock</option>
                <option value="out_of_stock" @selected($quantityFilter === 'out_of_stock')>Out of Stock</option>
                <option value="low_stock" @selected($quantityFilter === 'low_stock')>Low Stock</option>
            </select>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr auto;gap:15px;align-items:end;margin-top:10px;">
        <label style="display:flex;align-items:center;gap:7px;margin-bottom:10px;font-size:12px;font-weight:600;">
            <input type="checkbox" name="only_transaction" value="1" @checked($onlyTransaction)> Only Transaction Items
        </label>
        <div class="field stock-columns-field" style="margin:0;grid-column:1 / -1;">
            <label>Columns to Display</label>
            <select name="columns[]" class="select2 stock-columns-select" multiple data-placeholder="Choose columns">
                @foreach($availableColumns as $columnKey => $columnLabel)
                    <option value="{{ $columnKey }}" @selected(in_array($columnKey, $columns, true))>{{ $columnLabel }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:10px;grid-column:1 / -1;">
        <a href="{{ route('reports.stock-detailed') }}" class="btn btn-ghost">Reset</a>
        <button class="btn btn-primary" type="submit">Search / Apply Filters</button>
        </div>
    </div>
  </form>
</div>

@php $show = fn (string $column): bool => in_array($column, $columns, true); @endphp

<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead>
        <tr>
          @if($show('id'))<th>Item#</th>@endif
          @if($show('barcode'))<th>Barcode</th>@endif
          @if($show('product_name'))<th>Item Name</th>@endif
          @if($show('brand_name'))<th>Brand</th>@endif
          @if($show('opening'))<th style="text-align:right;">Opening</th>@endif
          @if($show('purchase'))<th style="text-align:right;">Purchase</th>@endif
          @if($show('transfer_in'))<th style="text-align:right;">Trf.In</th>@endif
          @if($show('transfer_out'))<th style="text-align:right;">Trf.Out</th>@endif
          @if($show('sales'))<th style="text-align:right;">Sales</th>@endif
          @if($show('sales_return'))<th style="text-align:right;">S.Return</th>@endif
          @if($show('issued'))<th style="text-align:right;">Issued</th>@endif
          @if($show('adjustment'))<th style="text-align:right;">Adj.</th>@endif
          @if($show('on_do'))<th style="text-align:right;">On DO</th>@endif
          @if($show('on_so'))<th style="text-align:right;">On SO</th>@endif
          @if($show('balance'))<th style="text-align:right;">Balance</th>@endif
        </tr>
      </thead>
      <tbody>
        @foreach($rows as $row)
        <tr>
          @if($show('id'))<td>{{ $row['id'] }}</td>@endif
          @if($show('barcode'))<td style="font-family:monospace;font-size:12px;">{{ $row['barcode'] }}</td>@endif
          @if($show('product_name'))<td style="font-weight:600;">{{ $row['product_name'] }}</td>@endif
          @if($show('brand_name'))<td>{{ $row['brand_name'] }}</td>@endif
          @if($show('opening'))<td style="text-align:right;">{{ number_format($row['opening']) }}</td>@endif
          @if($show('purchase'))<td style="text-align:right;">{{ number_format($row['purchase']) }}</td>@endif
          @if($show('transfer_in'))<td style="text-align:right;color:var(--c-teal);">{{ number_format($row['transfer_in']) }}</td>@endif
          @if($show('transfer_out'))<td style="text-align:right;color:var(--c-orange);">{{ number_format($row['transfer_out']) }}</td>@endif
          @if($show('sales'))<td style="text-align:right;">{{ number_format($row['sales']) }}</td>@endif
          @if($show('sales_return'))<td style="text-align:right;color:var(--c-green);">{{ number_format($row['sales_return']) }}</td>@endif
          @if($show('issued'))<td style="text-align:right;">{{ number_format($row['issued']) }}</td>@endif
          @if($show('adjustment'))<td style="text-align:right;">{{ number_format($row['adjustment']) }}</td>@endif
          @if($show('on_do'))<td style="text-align:right;color:var(--c-purple);">{{ number_format($row['on_do']) }}</td>@endif
          @if($show('on_so'))<td style="text-align:right;color:var(--c-primary);">{{ number_format($row['on_so']) }}</td>@endif
          @if($show('balance'))<td style="text-align:right;font-weight:700;background:var(--bg);">{{ number_format($row['balance']) }}</td>@endif
        </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr style="background:var(--surface-2);font-weight:700;">
          @php $labelCount = count(array_intersect(['id','barcode','product_name','brand_name'], $columns)); @endphp
          <th colspan="{{ max(1, $labelCount) }}">TOTAL</th>
          @if($show('opening'))<th style="text-align:right;">{{ number_format(collect($rows)->sum('opening')) }}</th>@endif
          @if($show('purchase'))<th style="text-align:right;">{{ number_format(collect($rows)->sum('purchase')) }}</th>@endif
          @if($show('transfer_in'))<th style="text-align:right;">{{ number_format(collect($rows)->sum('transfer_in')) }}</th>@endif
          @if($show('transfer_out'))<th style="text-align:right;">{{ number_format(collect($rows)->sum('transfer_out')) }}</th>@endif
          @if($show('sales'))<th style="text-align:right;">{{ number_format(collect($rows)->sum('sales')) }}</th>@endif
          @if($show('sales_return'))<th style="text-align:right;">{{ number_format(collect($rows)->sum('sales_return')) }}</th>@endif
          @if($show('issued'))<th style="text-align:right;">{{ number_format(collect($rows)->sum('issued')) }}</th>@endif
          @if($show('adjustment'))<th style="text-align:right;">{{ number_format(collect($rows)->sum('adjustment')) }}</th>@endif
          @if($show('on_do'))<th style="text-align:right;">{{ number_format(collect($rows)->sum('on_do')) }}</th>@endif
          @if($show('on_so'))<th style="text-align:right;">{{ number_format(collect($rows)->sum('on_so')) }}</th>@endif
          @if($show('balance'))<th style="text-align:right;font-size:15px;">{{ number_format(collect($rows)->sum('balance')) }}</th>@endif
        </tr>
      </tfoot>
    </table>
  </div>
</div>

@push('scripts')
<script>
function setStockDates(value) {
    const now = new Date();
    const yyyy = now.getFullYear();
    const mm = String(now.getMonth() + 1).padStart(2, '0');
    const dd = String(now.getDate()).padStart(2, '0');
    const today = `${yyyy}-${mm}-${dd}`;
    const first = `${yyyy}-${mm}-01`;
    if (value === 'today') {
        document.getElementById('stock-from').value = today;
        document.getElementById('stock-to').value = today;
    } else if (value === 'month') {
        document.getElementById('stock-from').value = first;
        document.getElementById('stock-to').value = today;
    }
}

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
