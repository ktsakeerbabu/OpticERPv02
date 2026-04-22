@extends('layouts.app')
@section('title','Order ' . $sale->invoice_no)

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">🧾 {{ $sale->invoice_no }}</div>
    <div class="page-sub">{{ $sale->invoice_date?->format('d F Y') }} · {{ $sale->branch?->name }}</div>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    <a href="{{ route('sales.orders.print', $sale) }}" target="_blank" class="btn btn-ghost btn-sm">🖨 Print</a>
    <a href="{{ route('sales.orders.whatsapp', $sale) }}" target="_blank" class="btn btn-green btn-sm">💬 Send WhatsApp</a>
    <a href="{{ route('sales.orders.collection', $sale) }}" class="btn btn-teal btn-sm">💰 Collect Payment</a>
    @if($sale->status !== 'cancelled')
    <form method="post" action="{{ route('sales.orders.cancel', $sale) }}" onsubmit="return confirm('Cancel this order?')">
      @csrf <button type="submit" class="btn btn-red btn-sm">✕ Cancel</button>
    </form>
    @endif
    <a href="{{ route('sales.index') }}" class="btn btn-ghost btn-sm">← Back</a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:16px;" class="order-layout">

  <div style="display:flex;flex-direction:column;gap:16px;">

    {{-- Customer --}}
    <div class="card card-pad">
      <div class="section-title">👤 Customer</div>
      @if($sale->customer)
      <div style="display:flex;align-items:center;gap:14px;">
        <div style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,var(--c-primary),var(--c-teal));display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:700;color:#fff;flex-shrink:0;">{{ strtoupper(substr($sale->customer->name,0,1)) }}</div>
        <div>
          <div style="font-weight:700;font-size:15px;">{{ $sale->customer->name }}</div>
          <div style="font-size:12px;color:var(--text-3);">
            {{ $sale->customer->phone ?? '' }}{{ $sale->customer->phone && $sale->customer->email ? ' · ' : '' }}{{ $sale->customer->email ?? '' }}
          </div>
          <span class="badge badge-gray" style="margin-top:4px;">{{ $sale->customer->code }}</span>
        </div>
      </div>
      @else
      <div style="color:var(--text-3);">Walk-in Customer</div>
      @endif
    </div>

    {{-- Prescription --}}
    @if($sale->prescribed_by)
    <div class="card card-pad">
      <div class="section-title">📋 Prescription</div>
      <div style="font-size:13px;color:var(--text-2);">Doctor: <strong>{{ $sale->prescribed_by }}</strong></div>
    </div>
    @endif

    {{-- Items --}}
    <div class="card">
      <div class="card-pad" style="border-bottom:1px solid var(--border);padding-bottom:14px;">
        <div class="section-title" style="margin-bottom:0;">📦 Order Items</div>
      </div>
      <div class="table-wrap">
        <table class="erp-table">
          <thead><tr><th>#</th><th>Product</th><th>Type</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Unit Price</th><th style="text-align:right;">Discount</th><th style="text-align:right;">Amount</th></tr></thead>
          <tbody>
            @foreach($sale->items as $i => $item)
            <tr>
              <td style="color:var(--text-3);">{{ $i+1 }}</td>
              <td style="font-weight:600;">{{ $item->product?->name ?? 'Product #'.$item->product_id }}</td>
              <td><span class="badge badge-gray">{{ ucwords(str_replace('_',' ',$item->item_type ?? '—')) }}</span></td>
              <td style="text-align:center;">{{ $item->quantity }}</td>
              <td style="text-align:right;">QR {{ number_format($item->unit_price,2) }}</td>
              <td style="text-align:right;color:var(--c-green);">{{ $item->discount_amount > 0 ? '- QR '.number_format($item->discount_amount,2) : '—' }}</td>
              <td style="text-align:right;font-weight:700;">QR {{ number_format($item->line_total,2) }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>{{-- end left --}}

  {{-- RIGHT: Summary --}}
  <div style="display:flex;flex-direction:column;gap:16px;">
    {{-- Status --}}
    <div class="card card-pad">
      <div class="section-title">📌 Status</div>
      <div style="display:flex;flex-direction:column;gap:8px;font-size:13px;">
        <div style="display:flex;justify-content:space-between;">
          <span style="color:var(--text-3);">Order Status</span>
          <span class="badge {{ $sale->status==='confirmed'?'badge-green':'badge-red' }}">{{ ucfirst($sale->status) }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;">
          <span style="color:var(--text-3);">Job Status</span>
          @php $jc=match($sale->job_status??''){'delivered'=>'badge-teal','ready'=>'badge-green','received','processing'=>'badge-orange','cancelled'=>'badge-red',default=>'badge-gray'}; @endphp
          <span class="badge {{ $jc }}">{{ ucwords(str_replace('_',' ',$sale->job_status??'—')) }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;">
          <span style="color:var(--text-3);">Payment</span>
          @php $pc=match($sale->payment_status){'paid'=>'badge-green','partial'=>'badge-orange',default=>'badge-red'}; @endphp
          <span class="badge {{ $pc }}">{{ ucfirst($sale->payment_status) }}</span>
        </div>
        @if($sale->payment_type)
        <div style="display:flex;justify-content:space-between;">
          <span style="color:var(--text-3);">Method</span>
          <span style="font-weight:600;">{{ ucwords(str_replace('_',' ',$sale->payment_type)) }}</span>
        </div>
        @endif
        @if($sale->delivery_date)
        <div style="display:flex;justify-content:space-between;">
          <span style="color:var(--text-3);">Delivery Date</span>
          <span style="font-weight:600;">{{ $sale->delivery_date->format('d M Y') }}</span>
        </div>
        @endif
        @if($sale->employee)
        <div style="display:flex;justify-content:space-between;">
          <span style="color:var(--text-3);">Sales Person</span>
          <span style="font-weight:600;">{{ $sale->employee->name }}</span>
        </div>
        @endif
      </div>
    </div>

    {{-- Totals --}}
    <div class="card card-pad">
      <div class="section-title">💰 Totals</div>
      <div style="display:flex;flex-direction:column;gap:8px;font-size:13px;">
        <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-3);">Gross Amount</span><span>QR {{ number_format($sale->gross_amount,2) }}</span></div>
        @if($sale->item_discount_amount > 0)
        <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-3);">Item Discounts</span><span style="color:var(--c-green);">- QR {{ number_format($sale->item_discount_amount,2) }}</span></div>
        @endif
        <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-3);">Sub Total</span><span>QR {{ number_format($sale->subtotal,2) }}</span></div>
        @if($sale->discount_amount > 0)
        <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-3);">Invoice Discount</span><span style="color:var(--c-green);">- QR {{ number_format($sale->discount_amount,2) }}</span></div>
        @endif
        @if($sale->tax_amount > 0)
        <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-3);">Tax ({{ $sale->tax_percent }}%)</span><span>QR {{ number_format($sale->tax_amount,2) }}</span></div>
        @endif
        <div style="display:flex;justify-content:space-between;border-top:2px solid var(--border);padding-top:10px;margin-top:4px;">
          <span style="font-family:var(--font-display);font-weight:700;font-size:15px;">TOTAL</span>
          <span style="font-family:var(--font-display);font-size:22px;font-weight:700;color:var(--c-primary-d);">QR {{ number_format($sale->grand_total,2) }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-3);">Amount Paid</span><span style="color:var(--c-green);font-weight:600;">QR {{ number_format($sale->amount_paid,2) }}</span></div>
        <div style="display:flex;justify-content:space-between;">
          <span style="color:var(--text-3);">Balance Due</span>
          <span style="font-weight:700;color:{{ $sale->balance_amount > 0 ? 'var(--c-red)' : 'var(--c-green)' }};">QR {{ number_format($sale->balance_amount,2) }}</span>
        </div>
      </div>

      @if($sale->balance_amount > 0)
      <a href="{{ route('sales.orders.collection', $sale) }}" class="btn btn-green" style="width:100%;margin-top:16px;justify-content:center;">💰 Collect QR {{ number_format($sale->balance_amount,2) }}</a>
      @endif
    </div>

  </div>
</div>

@push('styles')
<style>
@media(max-width:860px){.order-layout{grid-template-columns:1fr!important;}}
</style>
@endpush
@endsection
