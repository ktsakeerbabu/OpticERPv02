@extends('layouts.app')
@section('title','Invoice Templates')
@section('content')
<div class="page-header"><div><div class="page-title">🧾 Invoice Templates</div></div></div>
<div style="display:grid;grid-template-columns:200px 1fr;gap:16px;">
  <div class="card card-pad" style="height:fit-content;">
    @foreach([['Company','settings.company','🏢'],['Currency','settings.currency','💱'],['Tax','settings.tax','📊'],['Invoices','settings.invoices','🧾'],['Backup','settings.backup','💾'],['Logs','settings.logs','📋']] as [$l,$r,$i])
    <a href="{{ route($r) }}" style="display:flex;align-items:center;gap:8px;padding:9px 10px;border-radius:var(--radius-md);font-size:13px;font-weight:500;color:{{ request()->routeIs($r) ? 'var(--c-primary-d)' : 'var(--text-2)' }};background:{{ request()->routeIs($r) ? 'var(--c-primary-l)' : 'transparent' }};margin-bottom:2px;transition:var(--transition-s);">{{ $i }} {{ $l }}</a>
    @endforeach
  </div>
  <div class="card card-pad">
    <div class="section-title">Invoice Header & Footer</div>
    @if(session('success'))<div class="alert alert-success">✅ {{ session('success') }}</div>@endif
    <form method="post" action="{{ route('settings.invoices.save') }}">
      @csrf
      <div class="input-group">
        <div class="field"><label>Company Name (EN) *</label><input type="text" name="company_name_en" value="{{ $settings['company_name_en'] }}" required></div>
        <div class="field"><label>Company Name (AR)</label><input type="text" name="company_name_ar" value="{{ $settings['company_name_ar'] }}" dir="rtl"></div>
      </div>
      <div class="input-group">
        <div class="field"><label>Address (EN) *</label><input type="text" name="address_en" value="{{ $settings['address_en'] }}" required></div>
        <div class="field"><label>Address (AR)</label><input type="text" name="address_ar" value="{{ $settings['address_ar'] }}" dir="rtl"></div>
      </div>
      <div class="input-group">
        <div class="field"><label>Phone</label><input type="text" name="phone" value="{{ $settings['phone'] }}"></div>
        <div class="field"><label>Mobile</label><input type="text" name="mobile" value="{{ $settings['mobile'] }}"></div>
      </div>
      <div class="field"><label>Website</label><input type="text" name="website" value="{{ $settings['website'] }}"></div>
      <div class="input-group">
        <div class="field"><label>Invoice Title (EN)</label><input type="text" name="title_en" value="{{ $settings['title_en'] }}"></div>
        <div class="field"><label>Invoice Title (AR)</label><input type="text" name="title_ar" value="{{ $settings['title_ar'] }}" dir="rtl"></div>
      </div>
      <div class="field"><label>Tagline (EN)</label><input type="text" name="tagline_en" value="{{ $settings['tagline_en'] }}"></div>
      <div class="input-group">
        <div class="field"><label>Thank You Message (EN)</label><textarea name="thank_you_en" rows="2">{{ $settings['thank_you_en'] }}</textarea></div>
        <div class="field"><label>Thank You Message (AR)</label><textarea name="thank_you_ar" rows="2" dir="rtl">{{ $settings['thank_you_ar'] }}</textarea></div>
      </div>
      <div class="field"><label>Terms & Conditions (EN)</label><textarea name="terms_en" rows="4">{{ $settings['terms_en'] }}</textarea></div>
      <div class="field"><label>Terms & Conditions (AR)</label><textarea name="terms_ar" rows="4" dir="rtl">{{ $settings['terms_ar'] }}</textarea></div>
      <div class="field">
        <label>Show QR Code on Invoice</label>
        <div style="display:flex;align-items:center;gap:8px;padding:10px 14px;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-md);">
          <input type="checkbox" name="show_qr" value="1" {{ $settings['show_qr'] ? 'checked' : '' }} id="show_qr" style="width:18px;height:18px;accent-color:var(--c-primary);">
          <label for="show_qr" style="font-size:13px;color:var(--text-2);cursor:pointer;">Display QR code on printed invoices</label>
        </div>
      </div>
      <div style="display:flex;justify-content:flex-end;"><button type="submit" class="btn btn-primary">✓ Save Invoice Settings</button></div>
    </form>
  </div>
</div>
@endsection
