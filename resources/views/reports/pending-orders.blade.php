@extends('layouts.app')
@section('title','Pending Orders Report')
@section('content')
<div class="page-header">
  <div><div class="page-title">⏳ Pending Orders Report</div></div>
  <button onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
</div>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Order #</th><th>Date</th><th>Customer</th><th>Branch</th><th>Sales Person</th><th>Job Status</th><th>Payment</th><th style="text-align:right;">Total</th><th style="text-align:right;">Advance</th><th style="text-align:right;">Balance</th><th></th></tr></thead>
      <tbody>
        @foreach($orders as $o)
        <tr>
          <td><a href="{{ route('sales.orders.show',$o) }}" class="cell-link">{{ $o->invoice_no }}</a></td>
          <td>{{ $o->invoice_date?->format('d M Y') }}</td>
          <td>{{ $o->customer?->name ?? 'Walk-in' }}</td>
          <td>{{ $o->branch?->name }}</td>
          <td>{{ $o->employee?->name ?? '—' }}</td>
          <td>@php $jc=match($o->job_status??''){'ready'=>'badge-green','received'=>'badge-gray','processing'=>'badge-orange','lens_ordered','frame_ordered'=>'badge-orange',default=>'badge-gray'}; @endphp<span class="badge {{ $jc }}">{{ ucwords(str_replace('_',' ',$o->job_status??'—')) }}</span></td>
          <td>@php $pc=match($o->payment_status){'paid'=>'badge-green','partial'=>'badge-orange',default=>'badge-red'}; @endphp<span class="badge {{ $pc }}">{{ ucfirst($o->payment_status) }}</span></td>
          <td style="text-align:right;font-weight:700;">QR {{ number_format($o->grand_total,2) }}</td>
          <td style="text-align:right;color:var(--c-green);">QR {{ number_format($o->amount_paid,2) }}</td>
          <td style="text-align:right;color:var(--c-red);font-weight:700;">QR {{ number_format($o->balance_amount,2) }}</td>
          <td><a href="{{ route('sales.pos') }}?load={{ $o->id }}" class="btn btn-primary btn-sm">Deliver</a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="padding:16px;">{{ $orders->links() }}</div>
</div>
@endsection
