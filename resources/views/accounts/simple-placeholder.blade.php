@extends('layouts.app')
@section('title', $title ?? 'Accounts')
@section('content')
<div class="page-header">
  <div><div class="page-title">💰 {{ $title ?? 'Accounts' }}</div></div>
</div>
<div class="card card-pad" style="max-width:600px;">
  <div style="text-align:center;padding:40px 20px;">
    <div style="font-size:48px;margin-bottom:16px;">🚧</div>
    <div style="font-family:var(--font-display);font-size:18px;font-weight:600;margin-bottom:8px;">{{ $title ?? 'Under Development' }}</div>
    <p style="color:var(--text-3);font-size:13px;">This accounting module is being built. Core sales and purchase tracking are already functional.</p>
    <div style="margin-top:20px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
      <a href="{{ route('reports.profit') }}" class="btn btn-primary btn-sm">📊 Profit Report</a>
      <a href="{{ route('reports.purchases') }}" class="btn btn-ghost btn-sm">📦 Purchase Report</a>
    </div>
  </div>
</div>
@endsection
