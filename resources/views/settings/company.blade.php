@extends('layouts.app')
@section('title','Company Settings')
@section('content')
<div class="page-header"><div><div class="page-title">🏢 Company Settings</div></div></div>
<div style="display:grid;grid-template-columns:200px 1fr;gap:16px;" class="settings-grid">
  <div class="card card-pad" style="height:fit-content;">
    @foreach([['Company','settings.company','🏢'],['Currency','settings.currency','💱'],['Tax','settings.tax','📊'],['Invoices','settings.invoices','🧾'],['Backup','settings.backup','💾'],['Logs','settings.logs','📋']] as [$l,$r,$i])
    <a href="{{ route($r) }}" style="display:flex;align-items:center;gap:8px;padding:9px 10px;border-radius:var(--radius-md);font-size:13px;font-weight:500;color:{{ request()->routeIs($r) ? 'var(--c-primary-d)' : 'var(--text-2)' }};background:{{ request()->routeIs($r) ? 'var(--c-primary-l)' : 'transparent' }};margin-bottom:2px;transition:var(--transition-s);">{{ $i }} {{ $l }}</a>
    @endforeach
  </div>
  <div class="card card-pad">
    <div class="section-title">Company Information</div>
    @if(session('success'))<div class="alert alert-success">✅ {{ session('success') }}</div>@endif
    <form method="post" action="{{ route('settings.company.save') }}" enctype="multipart/form-data">
      @csrf
      <div class="input-group">
        <div class="field"><label>Company Name (English) *</label><input type="text" name="company_name_en" value="{{ \App\Models\Setting::get('company.name_en','AL DAR OPTICS') }}" required></div>
        <div class="field"><label>Company Name (Arabic)</label><input type="text" name="company_name_ar" value="{{ \App\Models\Setting::get('company.name_ar','') }}" dir="rtl"></div>
      </div>
      <div class="input-group">
        <div class="field"><label>Phone</label><input type="text" name="phone" value="{{ \App\Models\Setting::get('company.phone','') }}"></div>
        <div class="field"><label>Mobile</label><input type="text" name="mobile" value="{{ \App\Models\Setting::get('company.mobile','') }}"></div>
      </div>
      <div class="input-group">
        <div class="field"><label>Email</label><input type="email" name="email" value="{{ \App\Models\Setting::get('company.email','') }}"></div>
        <div class="field"><label>Website</label><input type="text" name="website" value="{{ \App\Models\Setting::get('company.website','') }}"></div>
      </div>
      <div class="field"><label>Address (English)</label><textarea name="address_en" rows="2">{{ \App\Models\Setting::get('company.address_en','') }}</textarea></div>
      <div class="input-group">
        <div class="field"><label>CR / Trade License No.</label><input type="text" name="cr_no" value="{{ \App\Models\Setting::get('company.cr_no','') }}"></div>
        <div class="field"><label>VAT / Tax Registration No.</label><input type="text" name="tax_no" value="{{ \App\Models\Setting::get('company.tax_no','') }}"></div>
      </div>
      <div class="field">
        <label>Company Logo</label>
        @if($logo = \App\Models\Setting::get('company.logo'))
        <div style="margin-bottom:8px;"><img src="{{ route('public.media', ['path' => $logo]) }}" alt="Company Logo" style="max-height:80px;border-radius:4px;border:1px solid var(--border);"></div>
        @endif
        <input type="file" name="company_logo" accept="image/*">
        <div style="font-size:11px;color:var(--text-3);margin-top:4px;">Recommended size: 200x80 pixels. Max size: 2MB.</div>
      </div>
      <div style="display:flex;justify-content:flex-end;">
        <button type="submit" class="btn btn-primary">✓ Save Settings</button>
      </div>
    </form>
  </div>
</div>
@push('styles')<style>@media(max-width:640px){.settings-grid{grid-template-columns:1fr!important;}}</style>@endpush
@endsection
