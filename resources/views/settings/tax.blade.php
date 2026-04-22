@extends('layouts.app')
@section('title','Tax Settings')
@section('content')
<div class="page-header"><div><div class="page-title">📊 Tax Settings</div></div></div>
<div style="display:grid;grid-template-columns:200px 1fr;gap:16px;">
  <div class="card card-pad" style="height:fit-content;">
    @foreach([['Company','settings.company','🏢'],['Currency','settings.currency','💱'],['Tax','settings.tax','📊'],['Invoices','settings.invoices','🧾'],['Backup','settings.backup','💾'],['Logs','settings.logs','📋']] as [$l,$r,$i])
    <a href="{{ route($r) }}" style="display:flex;align-items:center;gap:8px;padding:9px 10px;border-radius:var(--radius-md);font-size:13px;font-weight:500;color:{{ request()->routeIs($r) ? 'var(--c-primary-d)' : 'var(--text-2)' }};background:{{ request()->routeIs($r) ? 'var(--c-primary-l)' : 'transparent' }};margin-bottom:2px;transition:var(--transition-s);">{{ $i }} {{ $l }}</a>
    @endforeach
  </div>
  <div class="card card-pad">
    <div class="section-title">Tax Configuration</div>
    @if(session('success'))<div class="alert alert-success">✅ {{ session('success') }}</div>@endif
    <form method="post" action="{{ route('settings.tax.save') }}">
      @csrf
      <div class="input-group">
        <div class="field"><label>Default Tax % (VAT / GST)</label><input type="number" name="tax_percent" step="0.01" min="0" max="100" value="{{ \App\Models\Setting::get('tax.percent','0') }}"></div>
        <div class="field"><label>Tax Label</label><input type="text" name="tax_label" value="{{ \App\Models\Setting::get('tax.label','VAT') }}" placeholder="e.g. VAT, GST"></div>
      </div>
      <div class="input-group">
        <div class="field"><label>Other Tax %</label><input type="number" name="other_tax_percent" step="0.01" min="0" max="100" value="{{ \App\Models\Setting::get('tax.other_percent','0') }}"></div>
        <div class="field"><label>Other Tax Label</label><input type="text" name="other_tax_label" value="{{ \App\Models\Setting::get('tax.other_label','') }}" placeholder="e.g. Municipality Tax"></div>
      </div>
      <div class="field">
        <div style="display:flex;align-items:center;gap:8px;padding:10px 14px;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-md);">
          <input type="checkbox" name="tax_inclusive" value="1" {{ \App\Models\Setting::get('tax.inclusive','0')=='1' ? 'checked' : '' }} id="tax_inclusive" style="width:18px;height:18px;accent-color:var(--c-primary);">
          <label for="tax_inclusive" style="font-size:13px;color:var(--text-2);cursor:pointer;">Prices are tax-inclusive</label>
        </div>
      </div>
      <div style="display:flex;justify-content:flex-end;"><button type="submit" class="btn btn-primary">✓ Save Tax Settings</button></div>
    </form>
  </div>
</div>
@endsection
