@extends('layouts.app')
@section('title', $title ?? 'Page')
@section('content')
<div class="page-header">
  <div><div class="page-title">{{ $title ?? 'Page' }}</div></div>
</div>
<div class="card card-pad" style="max-width:500px;">
  <div style="text-align:center;padding:40px 20px;">
    <div style="font-size:48px;margin-bottom:16px;">🚧</div>
    <div style="font-family:var(--font-display);font-size:16px;font-weight:600;margin-bottom:8px;">Coming Soon</div>
    <p style="color:var(--text-3);font-size:13px;">{{ $message ?? 'This section is under development.' }}</p>
  </div>
</div>
@endsection
