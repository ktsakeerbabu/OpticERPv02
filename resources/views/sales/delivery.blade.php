@extends('layouts.app')
@section('title','🚚 Pending Delivery')
@section('content')
<div class="page-header">
  <div><div class="page-title">🚚 Pending Delivery</div></div>
  <a href="{{ route('sales.orders.create') }}" class="btn btn-primary">+ New Order</a>
</div>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Invoice</th><th>Date</th><th>Customer</th><th>Branch</th><th>Job Status</th><th>Payment</th><th style="text-align:right;">Total</th><th style="text-align:right;">Balance</th></tr></thead>
      <tbody>
        @foreach($sales as $s)
        <tr>
          <td><a href="{{ route('sales.orders.show', $s) }}" class="cell-link">{{ $s->invoice_no }}</a></td>
          <td>{{ $s->invoice_date?->format('d M Y') }}</td>
          <td>{{ $s->customer?->name ?? 'Walk-in' }}</td>
          <td>{{ $s->branch?->name ?? '—' }}</td>
          <td>@php $jc=match($s->job_status??''){'delivered'=>'badge-teal','ready'=>'badge-green','received'=>'badge-gray','processing'=>'badge-orange','cancelled'=>'badge-red',default=>'badge-gray'}; @endphp<span class="badge {{ $jc }}">{{ ucwords(str_replace('_',' ',$s->job_status??'—')) }}</span></td>
          <td>@php $pc=match($s->payment_status){'paid'=>'badge-green','partial'=>'badge-orange',default=>'badge-red'}; @endphp<span class="badge {{ $pc }}">{{ ucfirst($s->payment_status) }}</span></td>
          <td style="text-align:right;font-weight:700;">QR {{ number_format($s->grand_total,2) }}</td>
          <td style="text-align:right;font-weight:600;">QR {{ number_format($s->balance_amount,2) }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="padding:16px;">{{ $sales->links() }}</div>
</div>
@endsection