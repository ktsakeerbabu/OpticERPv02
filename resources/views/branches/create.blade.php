@extends('layouts.app')
@section('title','Add Branch')
@section('content')
<div class="page-header">
  <div><div class="page-title">🏢 Add Branch</div></div>
  <a href="{{ route('branches.index') }}" class="btn btn-ghost btn-sm">← Back</a>
</div>
<div style="max-width:600px;" class="card card-pad">
  <form method="post" action="{{ route('branches.store') }}">
    @csrf
    <div class="section-title">Branch Information</div>
    <div class="field"><label>Branch Name *</label><input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Main Branch" required></div>
    <div class="input-group">
      <div class="field"><label>Short Name</label><input type="text" name="short_name" value="{{ old('short_name') }}" placeholder="e.g. MB"></div>
      <div class="field"><label>Branch Code (Optional)</label><input type="text" name="code" value="{{ old('code') }}" placeholder="Auto-generated if empty"></div>
    </div>
    <div class="input-group">
      <div class="field"><label>Phone</label><input type="tel" name="phone" value="{{ old('phone') }}"></div>
      <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}"></div>
    </div>
    <div class="field"><label>Address</label><textarea name="address" rows="2" style="min-height:auto;">{{ old('address') }}</textarea></div>
    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
      <a href="{{ route('branches.index') }}" class="btn btn-ghost">Cancel</a>
      <button type="submit" class="btn btn-primary">✓ Save Branch</button>
    </div>
  </form>
</div>
@endsection
