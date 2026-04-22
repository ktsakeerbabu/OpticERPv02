@extends('layouts.app')
@section('title', 'Payment Voucher Report')

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">Payment Voucher Report</div>
    <div class="page-sub">Branch-wise filtered voucher register</div>
  </div>
  <a href="{{ route('payment-vouchers.create') }}" class="btn btn-primary">+ New Voucher</a>
</div>

<form method="get" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:flex-end;">
  <div class="field" style="margin-bottom:0;">
    <label>From</label>
    <input type="date" name="from" value="{{ $from }}">
  </div>
  <div class="field" style="margin-bottom:0;">
    <label>To</label>
    <input type="date" name="to" value="{{ $to }}">
  </div>
  <div class="field" style="margin-bottom:0;min-width:180px;">
    <label>Branch</label>
    <select name="branch_id">
      <option value="">All Branches</option>
      @foreach($branches as $branch)
      <option value="{{ $branch->id }}" @selected((string)$branchId === (string)$branch->id)>{{ $branch->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="field" style="margin-bottom:0;min-width:150px;">
    <label>Status</label>
    <select name="status">
      <option value="">All</option>
      <option value="draft" @selected($status === 'draft')>Draft</option>
      <option value="posted" @selected($status === 'posted')>Posted</option>
    </select>
  </div>
  <button type="submit" class="btn btn-primary">Filter</button>
  <a href="{{ route('payment-vouchers.report', array_merge(request()->query(), ['export' => 'csv'])) }}" class="btn btn-ghost">Export CSV</a>
</form>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead>
        <tr>
          <th>Date</th>
          <th>Doc No</th>
          <th>Branch</th>
          <th>Pay To</th>
          <th>Status</th>
          <th style="text-align:right;">Net Amount</th>
        </tr>
      </thead>
      <tbody>
        @foreach($rows as $voucher)
        <tr>
          <td>{{ $voucher->voucher_date->format('d M Y') }}</td>
          <td><a class="cell-link" href="{{ route('payment-vouchers.show', $voucher) }}">{{ $voucher->doc_no }}</a></td>
          <td>{{ $voucher->branch?->name }}</td>
          <td>
            @if($voucher->pay_to_type === 'supplier')
              {{ $voucher->supplier?->name }}
            @elseif($voucher->pay_to_type === 'account')
              {{ $voucher->payToAccount?->name }}
            @else
              {{ $voucher->pay_to_name }}
            @endif
          </td>
          <td>
            <span class="badge {{ $voucher->status === 'posted' ? 'badge-green' : 'badge-orange' }}">{{ strtoupper($voucher->status) }}</span>
          </td>
          <td style="text-align:right;font-weight:700;">{{ number_format($voucher->net_amount, 2) }}</td>
        </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <th colspan="5">TOTAL ({{ $rows->count() }} records)</th>
          <th style="text-align:right;">{{ number_format($total, 2) }}</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
@endsection
