@extends('layouts.app')
@section('title','Currency Settings')
@section('content')
<div class="page-header"><div><div class="page-title">💱 Currency Settings</div></div></div>
<div style="display:grid;grid-template-columns:200px 1fr;gap:16px;">
  <div class="card card-pad" style="height:fit-content;">
    @foreach([['Company','settings.company','🏢'],['Currency','settings.currency','💱'],['Tax','settings.tax','📊'],['Invoices','settings.invoices','🧾'],['Backup','settings.backup','💾'],['Logs','settings.logs','📋']] as [$l,$r,$i])
    <a href="{{ route($r) }}" style="display:flex;align-items:center;gap:8px;padding:9px 10px;border-radius:var(--radius-md);font-size:13px;font-weight:500;color:{{ request()->routeIs($r) ? 'var(--c-primary-d)' : 'var(--text-2)' }};background:{{ request()->routeIs($r) ? 'var(--c-primary-l)' : 'transparent' }};margin-bottom:2px;transition:var(--transition-s);">{{ $i }} {{ $l }}</a>
    @endforeach
  </div>
  <div class="card card-pad">
    <div class="section-title">Currency Configuration</div>
    @if(session('success'))<div class="alert alert-success">✅ {{ session('success') }}</div>@endif
    <form method="post" action="{{ route('settings.currency.save') }}">
      @csrf
      <div class="input-group">
        <div class="field"><label>Base Currency Code *</label><input type="text" name="base_currency" value="{{ $settings['base_currency'] }}" placeholder="QAR" maxlength="10"></div>
        <div class="field"><label>Currency Symbol *</label><input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] }}" placeholder="QR" maxlength="5"></div>
      </div>
      <div class="input-group">
        <div class="field"><label>Decimal Places</label><input type="number" name="decimal_places" value="{{ $settings['decimal_places'] }}" min="0" max="4"></div>
        <div class="field"><label>Thousand Separator</label><input type="text" name="thousand_separator" value="{{ $settings['thousand_separator'] }}" maxlength="2"></div>
      </div>
      <div class="field"><label>Decimal Separator</label><input type="text" name="decimal_separator" value="{{ $settings['decimal_separator'] }}" maxlength="2"></div>
      <div class="field"><label>Format Example</label><input type="text" name="format_example" value="{{ $settings['format_example'] }}" placeholder="QR 1,234.56"></div>
      <div style="display:flex;justify-content:flex-end;"><button type="submit" class="btn btn-primary">✓ Save Currency</button></div>
    </form>
  </div>
</div>
@endsection
