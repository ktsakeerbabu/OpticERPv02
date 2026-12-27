@extends('layouts.app')
@section('title','Branches')
@section('content')
<div class="page-header">
  <div><div class="page-title">🏢 Branches</div><div class="page-sub">Store locations &amp; branch management</div></div>
  <div style="display:flex;gap:8px;">
    <a href="{{ route('branches.stock') }}" class="btn btn-ghost btn-sm">Branch Stock</a>
    @if(auth()->user()->role === 'admin' || auth()->user()->hasPermission('Branch Management', 'add'))
    <a href="{{ route('branches.create') }}" class="btn btn-primary">+ Add Branch</a>
    @endif
  </div>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px;">
  @foreach($branches as $b)
  <div class="card card-pad">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
      <div style="width:44px;height:44px;border-radius:var(--radius-md);background:linear-gradient(135deg,var(--c-primary),var(--c-teal));display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">🏢</div>
      <div>
        <div style="font-family:var(--font-display);font-weight:700;font-size:15px;">{{ $b->name }} @if($b->short_name)<span style="color:var(--text-3);font-size:12px;font-weight:400;">({{ $b->short_name }})</span>@endif</div>
        <div style="font-size:11px;color:var(--text-3);margin-bottom:4px;">Code: {{ $b->code }}</div>
        <span class="badge {{ $b->is_active ? 'badge-green' : 'badge-red' }}">{{ $b->is_active ? 'Active' : 'Inactive' }}</span>
      </div>
    </div>
    <div style="font-size:12px;color:var(--text-3);display:flex;flex-direction:column;gap:4px;">
      @if($b->phone)<div>📞 {{ $b->phone }}</div>@endif
      @if($b->address)<div>📍 {{ $b->address }}</div>@endif
    </div>
  </div>
  @endforeach
</div>
@endsection
