@extends('layouts.app')
@section('title','Sales Invoices')

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">🧾 Sales Invoices</div>
    <div class="page-sub">All confirmed and pending orders</div>
  </div>
  <div style="display:flex;gap:8px;">
    <a href="{{ route('sales.pos') }}" class="btn btn-ghost btn-sm">💳 POS</a>
    <a href="{{ route('sales.orders.create') }}" class="btn btn-primary">+ New Order</a>
  </div>
</div>

{{-- Quick filter tabs --}}
<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
  <a href="{{ route('sales.index') }}" class="btn {{ !request()->query() ? 'btn-primary' : 'btn-ghost' }} btn-sm">All</a>
  <a href="{{ route('sales.delivery') }}" class="btn btn-ghost btn-sm">⏳ Pending Delivery</a>
  <a href="{{ route('sales.history') }}" class="btn btn-ghost btn-sm">📋 History</a>
  <a href="{{ route('sales.returns') }}" class="btn btn-ghost btn-sm">↩ Returns</a>
  <a href="{{ route('sales.cancellation') }}" class="btn btn-ghost btn-sm">✕ Cancelled</a>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead>
        <tr>
          <th>Invoice #</th>
          <th>Date</th>
          <th>Customer</th>
          <th>Branch</th>
          <th>Job Status</th>
          <th>Payment</th>
          <th style="text-align:right;">Total</th>
          <th style="text-align:right;">Balance</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @foreach($sales as $s)
        <tr>
          <td><a href="{{ route('sales.orders.show', $s) }}" class="cell-link">{{ $s->invoice_no }}</a></td>
          <td>{{ $s->invoice_date?->format('d M Y') }}</td>
          <td>{{ $s->customer?->name ?? 'Walk-in' }}</td>
          <td>{{ $s->branch?->name ?? '—' }}</td>
          <td>
            @php $jc=match($s->job_status??''){
              'delivered'=>'badge-teal','ready'=>'badge-green','received','processing'=>'badge-orange',
              'cancelled'=>'badge-red',default=>'badge-gray'}; @endphp
            <span class="badge {{ $jc }}">{{ ucwords(str_replace('_',' ',$s->job_status??'—')) }}</span>
          </td>
          <td>
            @php $pc=match($s->payment_status){'paid'=>'badge-green','partial'=>'badge-orange',default=>'badge-red'}; @endphp
            <span class="badge {{ $pc }}">{{ ucfirst($s->payment_status) }}</span>
          </td>
          <td style="text-align:right;font-weight:700;">QR {{ number_format($s->grand_total,2) }}</td>
          <td style="text-align:right;color:{{ $s->balance_amount > 0 ? 'var(--c-red)' : 'var(--c-green)' }};font-weight:600;">
            QR {{ number_format($s->balance_amount,2) }}
          </td>
          <td style="text-align:right;white-space:nowrap;">
            <a href="{{ route('sales.orders.show', $s) }}" class="btn btn-ghost btn-sm">View</a>
            <a href="{{ route('sales.orders.whatsapp', $s) }}" target="_blank" class="btn btn-ghost btn-sm" title="Send via WhatsApp">💬</a>
            <form action="{{ route('sales.orders.destroy', $s) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this invoice? Stock will be restored.');" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--c-red);padding:4px 8px;">🗑️</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="padding:16px;">{{ $sales->links() }}</div>
</div>
@endsection
