@extends('layouts.app')
@section('title','Collect Payment — ' . $sale->invoice_no)

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">💰 Collect Payment</div>
    <div class="page-sub">{{ $sale->invoice_no }} · {{ $sale->customer?->name ?? 'Walk-in' }}</div>
  </div>
  <a href="{{ route('sales.orders.show', $sale) }}" class="btn btn-ghost btn-sm">← Back to Order</a>
</div>

<div style="max-width:520px;">
  <div class="card card-pad" style="margin-bottom:16px;">
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:16px;">
      <div style="text-align:center;padding:14px;background:var(--bg);border-radius:var(--radius-md);">
        <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;">Order Total</div>
        <div style="font-family:var(--font-display);font-size:18px;font-weight:700;">QR {{ number_format($sale->grand_total,2) }}</div>
      </div>
      <div style="text-align:center;padding:14px;background:var(--c-green-l);border-radius:var(--radius-md);">
        <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;">Already Paid</div>
        <div style="font-family:var(--font-display);font-size:18px;font-weight:700;color:var(--c-green);">QR {{ number_format($sale->amount_paid,2) }}</div>
      </div>
      <div style="text-align:center;padding:14px;background:var(--c-red-l);border-radius:var(--radius-md);">
        <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;">Balance Due</div>
        <div style="font-family:var(--font-display);font-size:18px;font-weight:700;color:var(--c-red);">QR {{ number_format($sale->balance_amount,2) }}</div>
      </div>
    </div>
  </div>

  <div class="card card-pad">
    <div class="section-title">Record Payment</div>
    <form method="post" action="{{ route('sales.orders.collection.store', $sale) }}">
      @csrf
      <div class="field">
        <label>Amount Being Paid Now *</label>
        <input type="number" step="0.01" name="amount_paid" value="{{ old('amount_paid', $sale->balance_amount) }}" min="0" required style="font-size:22px;font-weight:700;text-align:right;">
      </div>
      <div class="field">
        <label>Payment Type</label>
        <select name="payment_type">
          <option value="">Select</option>
          <option value="cash">💵 Cash</option>
          <option value="card">💳 Card</option>
          <option value="bank_transfer">🏦 Bank Transfer</option>
          <option value="insurance">🏥 Insurance</option>
        </select>
      </div>
      <div class="input-group">
        <div class="field"><label>Reference #</label><input type="text" name="payment_reference" value="{{ old('payment_reference') }}" placeholder="Card / transfer ref"></div>
        <div class="field"><label>Approval Code</label><input type="text" name="payment_approval_code" value="{{ old('payment_approval_code') }}" placeholder="Approval code"></div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
        <a href="{{ route('sales.orders.show', $sale) }}" class="btn btn-ghost">Cancel</a>
        <button type="submit" class="btn btn-green">✓ Confirm Payment</button>
      </div>
    </form>
  </div>
</div>
@endsection
