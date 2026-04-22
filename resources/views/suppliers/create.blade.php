@extends('layouts.app')
@section('title','Add Supplier')
@section('content')
<div class="page-header">
  <div><div class="page-title">🏭 Add Supplier</div></div>
  <a href="{{ route('suppliers.index') }}" class="btn btn-ghost btn-sm">← Back</a>
</div>
<div style="max-width:640px;" class="card card-pad">
  <form method="post" action="{{ route('suppliers.store') }}">
    @csrf
    <div class="section-title">Supplier Information</div>
    <div class="input-group">
      <div class="field"><label>Company Name *</label><input type="text" name="name" value="{{ old('name') }}" placeholder="Supplier company name" required></div>
      <div class="field"><label>Contact Person</label><input type="text" name="contact_person" value="{{ old('contact_person') }}" placeholder="Primary contact name"></div>
    </div>
    <div class="input-group">
      <div class="field"><label>Phone *</label><input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+974 XXXX XXXX" required></div>
      <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="supplier@company.com"></div>
    </div>
    <div class="divider"></div>
    <div class="section-title">Address</div>
    <div class="input-group">
      <div class="field"><label>City</label><input type="text" name="city" value="{{ old('city') }}"></div>
      <div class="field"><label>Country</label><input type="text" name="country" value="{{ old('country','Qatar') }}"></div>
    </div>
    <div class="field"><label>Address</label><textarea name="address" rows="2">{{ old('address') }}</textarea></div>
    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
      <a href="{{ route('suppliers.index') }}" class="btn btn-ghost">Cancel</a>
      <button type="submit" class="btn btn-primary">✓ Save Supplier</button>
    </div>
  </form>
</div>
@endsection
