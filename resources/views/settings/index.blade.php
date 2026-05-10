@extends('layouts.app')
@section('title', $title ?? 'Settings')
@section('content')
<div class="page-header">
  <div><div class="page-title">⚙️ {{ $title ?? 'Settings' }}</div></div>
</div>
<div style="display:grid;grid-template-columns:200px 1fr;gap:16px;">
  <div class="card card-pad" style="height:fit-content;">
    @foreach([
      ['Company','settings.company','🏢'],
      ['Currency','settings.currency','💱'],
      ['Tax','settings.tax','📊'],
      ['Invoices','settings.invoices','🧾'],
      ['Barcode Labels','barcode.setup','🔖'],
      ['Backup','settings.backup','💾'],
      ['Logs','settings.logs','📋'],
    ] as [$label,$route,$icon])
    <a href="{{ route($route) }}" style="display:flex;align-items:center;gap:8px;padding:9px 10px;border-radius:var(--radius-md);font-size:13px;font-weight:500;color:{{ request()->routeIs($route) ? 'var(--c-primary-d)' : 'var(--text-2)' }};background:{{ request()->routeIs($route) ? 'var(--c-primary-l)' : 'transparent' }};margin-bottom:2px;transition:var(--transition-s);">
      <span>{{ $icon }}</span>{{ $label }}
    </a>
    @endforeach
  </div>
  <div class="card card-pad">
    <div class="section-title">{{ $title ?? 'Settings' }}</div>
    <p style="color:var(--text-3);font-size:13px;">{{ $message ?? 'This section is under development.' }}</p>
  </div>
</div>
@endsection
