@extends('layouts.app')
@section('title','New Card Reconciliation')

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">New Card Reconciliation</div>
    <div class="page-sub">Credit card settlement and bank deposit</div>
  </div>
  <a href="{{ route('card-reconciliations.index') }}" class="btn btn-ghost">Back</a>
</div>

<form method="get" class="card card-pad" style="margin-bottom:12px;">
  <div class="input-group" style="grid-template-columns:repeat(4,minmax(0,1fr));">
    <div class="field"><label>From</label><input type="date" name="from" value="{{ request('from') }}"></div>
    <div class="field"><label>To</label><input type="date" name="to" value="{{ request('to') }}"></div>
    <div class="field">
      <label>Location</label>
      <select name="location_id"><option value="">All</option>@foreach($branches as $b)<option value="{{ $b->id }}" @selected((string)request('location_id')===(string)$b->id)>{{ $b->name }}</option>@endforeach</select>
    </div>
    <div class="field">
      <label>Card Type</label>
      <select name="card_type">
        <option value="">All</option><option @selected(request('card_type')==='VISA')>VISA</option><option @selected(request('card_type')==='MASTER')>MASTER</option><option @selected(request('card_type')==='AMEX')>AMEX</option>
      </select>
    </div>
  </div>
  <button class="btn btn-primary btn-sm" type="submit">Filter</button>
</form>

<form method="post" action="{{ route('card-reconciliations.store') }}" id="rec-form">
  @csrf
  <div class="card card-pad">
    <div class="input-group" style="grid-template-columns:repeat(3,minmax(0,1fr));">
      <div class="field"><label>Doc No</label><input value="{{ $nextDocNo }}" readonly></div>
      <div class="field"><label>Date</label><input type="date" name="date" value="{{ date('Y-m-d') }}" required></div>
      <div class="field"><label>Deposit To (Bank)</label><select name="bank_id" required>@foreach($banks as $a)<option value="{{ $a->id }}">{{ $a->full_code }}</option>@endforeach</select></div>
      <div class="field"><label>Location</label><select name="location_id" required>@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select></div>
      <div class="field"><label>Commission Expense A/C</label><select name="commission_account_id"><option value="">-- None --</option>@foreach($expenseAccounts as $a)<option value="{{ $a->id }}">{{ $a->full_code }}</option>@endforeach</select></div>
      <div class="field"><label>Memo</label><input name="memo" placeholder="Settlement memo"></div>
    </div>
  </div>

  <div class="card" style="margin-top:12px;">
    <div class="table-wrap">
      <table class="erp-table" id="txn-table">
        <thead><tr><th><input type="checkbox" id="chk-all"></th><th>Date</th><th>Invoice</th><th>Loc</th><th>Party</th><th>Card Type</th><th>Card No</th><th style="text-align:right;">Amount</th></tr></thead>
        <tbody>
        @forelse($transactions as $t)
          <tr>
            <td><input type="checkbox" class="txn-chk" name="transactions[]" value="{{ $t->id }}" data-amount="{{ (float)$t->amount }}"></td>
            <td>{{ $t->date?->format('d M Y') }}</td><td>{{ $t->invoice_no }}</td><td>{{ $t->branch?->name }}</td><td>{{ $t->customer_name }}</td><td>{{ $t->card_type }}</td><td>{{ $t->card_last4 ? '****'.$t->card_last4 : '-' }}</td>
            <td style="text-align:right;font-weight:700;">{{ number_format($t->amount,2) }}</td>
          </tr>
        @empty
          <tr><td colspan="8" style="text-align:center;color:var(--text-3);padding:28px;">No unreconciled card transactions found.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-pad" style="border-top:1px solid var(--border);display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;">
      <div class="field"><label>Total Deposit</label><input id="total" value="0.00" readonly></div>
      <div class="field"><label>Commission %</label><input type="number" id="commission_percent" name="commission_percent" step="0.01" value="2"></div>
      <div class="field"><label>Commission Amount</label><input type="number" id="commission_amount" name="commission_amount" step="0.01" value="0"></div>
      <div class="field"><label>Adjustment</label><input type="number" id="adjustment" name="adjustment" step="0.01" value="0"></div>
      <div class="field"><label>Net Deposit</label><input id="net" value="0.00" readonly></div>
    </div>
    <div class="card-pad" style="border-top:1px solid var(--border);display:flex;justify-content:flex-end;">
      <button type="submit" class="btn btn-primary">Save Reconciliation</button>
    </div>
  </div>
</form>
@endsection

@push('scripts')
<script>
(function(){
  const chkAll=document.getElementById('chk-all');
  const rows=[...document.querySelectorAll('.txn-chk')];
  const total=document.getElementById('total');
  const cp=document.getElementById('commission_percent');
  const ca=document.getElementById('commission_amount');
  const ad=document.getElementById('adjustment');
  const net=document.getElementById('net');
  let manualCommission=false;
  function recalc(){
    const t=rows.filter(r=>r.checked).reduce((s,r)=>s+(parseFloat(r.dataset.amount)||0),0);
    total.value=t.toFixed(2);
    if(!manualCommission){ ca.value=(t*((parseFloat(cp.value)||0)/100)).toFixed(2); }
    const n=t-(parseFloat(ca.value)||0)-(parseFloat(ad.value)||0);
    net.value=n.toFixed(2);
  }
  chkAll?.addEventListener('change',()=>{rows.forEach(r=>r.checked=chkAll.checked);recalc();});
  rows.forEach(r=>r.addEventListener('change',recalc));
  cp.addEventListener('input',()=>{manualCommission=false;recalc();});
  ca.addEventListener('input',()=>{manualCommission=true;recalc();});
  ad.addEventListener('input',recalc);
  recalc();
})();
</script>
@endpush
