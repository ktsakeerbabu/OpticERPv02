@extends('layouts.app')
@section('title','Sales Returns Report')
@section('content')
<div class="page-header">
  <div><div class="page-title">↩ Sales Returns Report</div></div>
  <a href="{{ route('sales.returns.create') }}" class="btn btn-primary">+ New Return</a>
</div>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Return #</th><th>Date</th><th>Original Invoice</th><th>Customer</th><th>Type</th><th>Refund Method</th><th>Status</th><th style="text-align:right;">Refund Amount</th></tr></thead>
      <tbody>
        @foreach($returns as $r)
        <tr>
          <td style="font-weight:700;color:var(--c-red);">{{ $r->return_no }}</td>
          <td>{{ $r->return_date?->format('d M Y') }}</td>
          <td><a href="{{ route('sales.orders.show',$r->sale) }}" class="cell-link">{{ $r->sale?->invoice_no }}</a></td>
          <td>{{ $r->customer?->name ?? 'Walk-in' }}</td>
          <td><span class="badge badge-orange">{{ ucfirst($r->return_type) }}</span></td>
          <td><span class="badge badge-blue">{{ ucwords(str_replace('_',' ',$r->refund_method)) }}</span></td>
          <td><span class="badge {{ $r->status==='approved'?'badge-green':'badge-gray' }}">{{ ucfirst($r->status) }}</span></td>
          <td style="text-align:right;font-weight:700;color:var(--c-red);">QR {{ number_format($r->refund_amount,2) }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="padding:16px;">{{ $returns->links() }}</div>
</div>
@endsection
