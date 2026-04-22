@extends('layouts.app')
@section('title','Add Customer')

@section('content')
<div class="page-header">
  <div><div class="page-title">👤 Add New Customer</div></div>
  <a href="{{ route('customers.index') }}" class="btn btn-ghost btn-sm">← Back</a>
</div>

<div style="max-width:700px;">
  <div class="card card-pad">
    <form method="post" action="{{ route('customers.store') }}">
      @csrf
      <div class="section-title">Personal Information</div>
      <div class="input-group">
        <div class="field"><label>Full Name *</label><input type="text" name="name" value="{{ old('name') }}" placeholder="Customer full name" required></div>
        <div class="field"><label>Mobile Number *</label><input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+974 XXXX XXXX"></div>
      </div>
      <div class="input-group">
        <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="email@example.com"></div>
        <div class="field"><label>Date of Birth</label><input type="date" name="dob" value="{{ old('dob') }}"></div>
      </div>
      <div class="input-group">
        <div class="field"><label>Gender</label><select name="gender"><option value="">Select gender</option><option value="male" {{ old('gender')=='male'?'selected':'' }}>Male</option><option value="female" {{ old('gender')=='female'?'selected':'' }}>Female</option><option value="other" {{ old('gender')=='other'?'selected':'' }}>Other</option></select></div>
        <div class="field"><label>Preferred Language</label><select name="preferred_language"><option value="">Select</option><option value="English">English</option><option value="Arabic">Arabic</option></select></div>
      </div>
      <div class="divider"></div>
      <div class="section-title">Address</div>
      <div class="field"><label>Address Line 1</label><input type="text" name="address_line1" value="{{ old('address_line1') }}" placeholder="Street, building"></div>
      <div class="input-group">
        <div class="field"><label>City</label><input type="text" name="city" value="{{ old('city') }}" placeholder="City"></div>
        <div class="field"><label>Country</label><input type="text" name="country" value="{{ old('country','Qatar') }}" placeholder="Country"></div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
        <a href="{{ route('customers.index') }}" class="btn btn-ghost">Cancel</a>
        <button type="submit" class="btn btn-primary">✓ Save Customer</button>
      </div>
    </form>
  </div>
</div>
@endsection
