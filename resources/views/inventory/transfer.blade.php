@extends('layouts.app')
@section('title','Stock Transfer')
@section('content')
<div class="page-header">
  <div><div class="page-title">🔄 Stock Transfer</div><div class="page-sub">Move stock between branches</div></div>
</div>
<div style="max-width:520px;" class="card card-pad">
  @if(session('success'))<div class="alert alert-success">✅ {{ session('success') }}</div>@endif
  <div class="section-title">Transfer Details</div>
  <form method="post" action="{{ route('inventory.transfer.save') }}">
    @csrf
    <div class="input-group">
      <div class="field"><label>From Branch *</label><select name="from_branch_id" class="select2" required><option value="">Select source</option>@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select></div>
      <div class="field"><label>To Branch *</label><select name="to_branch_id" class="select2" required><option value="">Select destination</option>@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select></div>
    </div>
    <div class="field"><label>Product *</label><select name="product_id" class="select2" required><option value="">Select product</option>@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }} ({{ $p->sku }})</option>@endforeach</select></div>
    <div class="field"><label>Quantity *</label><input type="number" name="quantity" min="1" value="{{ old('quantity',1) }}" required></div>
    <div style="display:flex;gap:10px;justify-content:flex-end;">
      <button type="submit" class="btn btn-primary">✓ Transfer Stock</button>
    </div>
  </form>
</div>
@endsection
