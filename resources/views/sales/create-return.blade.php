@extends('layouts.app')
@section('title','Sales Return')
@section('content')
<div class="page-header">
  <div><div class="page-title">↩ Sales Return (Credit Note)</div><div class="page-sub">Link invoice, validate qty, and process return workflow</div></div>
  <a href="{{ route('sales.returns') }}" class="btn btn-ghost btn-sm">← Back</a>
</div>

@if(!$sale)
<div class="card card-pad" style="max-width:640px;margin-bottom:16px;">
  <div class="section-title">Find Invoice</div>
  <form method="get" action="{{ route('sales.returns.create') }}" style="display:flex;gap:8px;">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Invoice no / customer name / mobile"
      style="flex:1;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-md);padding:10px 14px;font-size:14px;">
    <button type="submit" class="btn btn-primary">Search</button>
  </form>
  @php
    $q = request('q');
    $foundSales = collect();
    if($q){
      $foundSales = \App\Models\Sale::with(['customer','branch'])
        ->where('status','confirmed')
        ->where(function($query) use ($q){
          $query->where('invoice_no','like',"%$q%")
                ->orWhereHas('customer',fn($cq)=>$cq->where('phone','like',"%$q%")->orWhere('name','like',"%$q%"));
        })->take(20)->get();
    }
  @endphp
  @if($foundSales->count())
  <div style="margin-top:14px;border:1px solid var(--border);border-radius:var(--radius-md);overflow:hidden;">
    @foreach($foundSales as $fs)
    <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border-bottom:1px solid var(--border);">
      <div>
        <div style="font-weight:700;">{{ $fs->invoice_no }}</div>
        <div style="font-size:12px;color:var(--text-3);">{{ $fs->customer?->name ?? 'Walk-in' }} · {{ $fs->invoice_date?->format('d M Y') }}</div>
      </div>
      <a href="{{ route('sales.returns.create',['sale_id'=>$fs->id]) }}" class="btn btn-primary btn-sm">Load</a>
    </div>
    @endforeach
  </div>
  @elseif($q)
  <div style="margin-top:12px;color:var(--text-3);">No invoices found.</div>
  @endif
</div>
@else
<form method="post" action="{{ route('sales.returns.store') }}" id="sales-return-form">
  @csrf
  <input type="hidden" name="sale_id" value="{{ $sale->id }}">
  <input type="hidden" name="branch_id" value="{{ $sale->branch_id }}">

  <div class="card card-pad" style="margin-bottom:12px;display:grid;grid-template-columns:repeat(6,minmax(120px,1fr));gap:10px;">
    <div><div style="font-size:11px;color:var(--text-3);">Customer</div><div style="font-weight:700;">{{ $sale->customer?->name ?? 'Walk-in' }}</div></div>
    <div><div style="font-size:11px;color:var(--text-3);">Invoice Ref</div><div style="font-weight:700;">{{ $sale->invoice_no }}</div></div>
    <div><div style="font-size:11px;color:var(--text-3);">Location</div><div style="font-weight:700;">{{ $sale->branch?->name ?? '—' }}</div></div>
    <div><div style="font-size:11px;color:var(--text-3);">Sales Person</div><div style="font-weight:700;">{{ $sale->employee?->name ?? '—' }}</div></div>
    <div class="field" style="margin:0;"><label>Return Date</label><input type="date" name="return_date" value="{{ date('Y-m-d') }}" required></div>
    <div class="field" style="margin:0;"><label>Return Type</label><select name="return_type"><option value="partial">Partial</option><option value="full">Full</option></select></div>
  </div>

  <div class="card" style="margin-bottom:12px;">
    <div class="table-wrap">
      <table class="erp-table">
        <thead>
          <tr>
            <th>Item Name</th><th>Item Code</th><th style="text-align:right;">Sold Qty</th><th style="text-align:right;">Already Returned</th><th style="text-align:right;">Balance Qty</th><th style="text-align:right;">Returned Qty</th><th style="text-align:right;">Price</th><th style="text-align:right;">Amount</th>
          </tr>
        </thead>
        <tbody>
        @foreach($sale->items as $i => $item)
          @php
            $already = (int)($returnedQtyBySaleItem[$item->id] ?? 0);
            $balance = max(0, (int)$item->quantity - $already);
          @endphp
          <tr>
            <td>{{ $item->product?->name }}</td>
            <td>{{ $item->product?->sku }}</td>
            <td style="text-align:right;">{{ $item->quantity }}</td>
            <td style="text-align:right;">{{ $already }}</td>
            <td style="text-align:right;font-weight:700;">{{ $balance }}</td>
            <td style="text-align:right;">
              <input type="hidden" name="items[{{ $i }}][sale_item_id]" value="{{ $item->id }}">
              <input type="hidden" name="items[{{ $i }}][product_id]" value="{{ $item->product_id }}">
              <input type="number" name="items[{{ $i }}][quantity]" value="{{ $balance>0 ? 1 : 0 }}" min="0" max="{{ $balance }}" class="ret-qty" data-max="{{ $balance }}" data-price="{{ $item->unit_price }}" style="width:90px;text-align:right;">
            </td>
            <td style="text-align:right;">{{ number_format((float)$item->unit_price,2) }}</td>
            <td style="text-align:right;" class="line-amount">0.00</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="card card-pad" style="display:grid;grid-template-columns:repeat(4,minmax(160px,1fr));gap:10px;margin-bottom:12px;">
    <div class="field" style="margin:0;">
      <label>Return Reason</label>
      <select name="reason_code">
        <option value="damaged">Damaged</option>
        <option value="expired">Expired</option>
        <option value="wrong_item">Wrong Item</option>
        <option value="customer_return">Customer Return</option>
        <option value="other">Other</option>
      </select>
    </div>
    <div class="field" style="margin:0;">
      <label>Refund Method</label>
      <select name="refund_method">
        <option value="cash">Cash</option>
        <option value="card">Card</option>
        <option value="credit_note">Credit Note</option>
        <option value="bank_transfer">Bank Transfer</option>
      </select>
    </div>
    <div class="field" style="margin:0;"><label>Reason Details</label><input type="text" name="reason" placeholder="Short reason"></div>
    <div class="field" style="margin:0;"><label>Remarks</label><input type="text" name="remarks" placeholder="Optional remarks"></div>
  </div>

  <div class="card card-pad" style="display:flex;justify-content:space-between;align-items:center;">
    <div>
      <div style="font-size:11px;color:var(--text-3);">Net Return Amount</div>
      <div id="net-return" style="font-size:28px;font-weight:700;color:var(--c-green);">QR 0.00</div>
    </div>
    <div style="display:flex;gap:8px;">
      <button type="submit" name="workflow_action" value="save_draft" class="btn btn-ghost">Save Draft</button>
      <button type="submit" name="workflow_action" value="process" class="btn btn-primary">Process Return</button>
      <a href="#" id="print-credit-note" class="btn btn-ghost" onclick="alert('Print available after saving return.');return false;">Print Credit Note</a>
      <a href="{{ route('sales.returns') }}" class="btn btn-ghost">Exit</a>
    </div>
  </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const qtyInputs = Array.from(document.querySelectorAll('.ret-qty'));
  function recalc() {
    let net = 0;
    qtyInputs.forEach((input) => {
      const max = parseInt(input.dataset.max || '0', 10);
      let qty = parseInt(input.value || '0', 10);
      if (qty < 0) qty = 0;
      if (qty > max) qty = max;
      input.value = qty;
      const price = parseFloat(input.dataset.price || '0');
      const amount = qty * price;
      net += amount;
      const td = input.closest('tr').querySelector('.line-amount');
      if (td) td.textContent = amount.toFixed(2);
    });
    const netEl = document.getElementById('net-return');
    if (netEl) netEl.textContent = 'QR ' + net.toFixed(2);
  }
  qtyInputs.forEach((i) => { i.addEventListener('input', recalc); i.addEventListener('change', recalc); });
  recalc();
});
</script>
@endpush
@endif
@endsection
