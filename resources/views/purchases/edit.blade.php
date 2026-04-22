@extends('layouts.app')
@section('title','Edit Purchase')

@section('content')
<div class="page-header">
  <div><div class="page-title">Edit Purchase {{ $purchase->purchase_no }}</div></div>
  <a href="{{ route('purchases.show',$purchase) }}" class="btn btn-ghost">Back</a>
</div>

<form method="post" action="{{ route('purchases.update',$purchase) }}">
  @csrf
  @method('PUT')
  <div class="card card-pad" style="margin-bottom:12px;display:grid;grid-template-columns:repeat(4,minmax(180px,1fr));gap:10px;">
    <div class="field"><label>Branch</label><select name="branch_id" class="select2" required>@foreach($branches as $b)<option value="{{ $b->id }}" @selected($purchase->branch_id===$b->id)>{{ $b->name }}</option>@endforeach</select></div>
    <div class="field"><label>Supplier</label><select name="supplier_id" class="select2" required>@foreach($suppliers as $s)<option value="{{ $s->id }}" @selected($purchase->supplier_id===$s->id)>{{ $s->name }}</option>@endforeach</select></div>
    <div class="field"><label>Date</label><input type="date" name="purchase_date" value="{{ optional($purchase->purchase_date)->format('Y-m-d') }}" required></div>
    <div class="field"><label>Status</label><select name="status"><option value="draft" @selected($purchase->status==='draft')>Draft</option><option value="confirmed" @selected($purchase->status==='confirmed')>Confirmed</option></select></div>
  </div>

  <div class="card">
    <div class="table-wrap">
      <table class="erp-table">
        <thead><tr><th>Product</th><th>Code</th><th>Qty</th><th>Rate</th><th>Disc</th><th>Tax</th></tr></thead>
        <tbody>
          @foreach($purchase->items as $i => $it)
          <tr>
            <td><select name="items[{{ $i }}][product_id]" class="select2" required>@foreach($products as $p)<option value="{{ $p->id }}" @selected($it->product_id===$p->id)>{{ $p->name }}</option>@endforeach</select></td>
            <td><input type="text" name="items[{{ $i }}][item_code]" value="{{ $it->item_code }}"></td>
            <td><input type="number" name="items[{{ $i }}][quantity]" value="{{ $it->quantity }}" min="1"></td>
            <td><input type="number" name="items[{{ $i }}][rate]" value="{{ $it->rate }}" step="0.01" min="0"></td>
            <td><input type="number" name="items[{{ $i }}][discount_amount]" value="{{ $it->discount_amount }}" step="0.01" min="0"></td>
            <td><input type="number" name="items[{{ $i }}][tax_amount]" value="{{ $it->tax_amount }}" step="0.01" min="0"></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="card card-pad" style="margin-top:12px;display:grid;grid-template-columns:repeat(4,minmax(180px,1fr));gap:10px;">
    <div class="field"><label>Discount</label><input type="number" name="discount_amount" value="{{ $purchase->discount_amount }}" step="0.01" min="0"></div>
    <div class="field"><label>Tax</label><input type="number" name="tax_amount" value="{{ $purchase->tax_amount }}" step="0.01" min="0"></div>
    <div class="field"><label>Charges</label><input type="number" name="charges" value="{{ $purchase->charges }}" step="0.01" min="0"></div>
    <div class="field"><label>Remarks</label><input type="text" name="remarks" value="{{ $purchase->remarks }}"></div>
  </div>
  <div style="margin-top:12px;"><button class="btn btn-primary" type="submit">Update Purchase</button></div>
</form>
@endsection
