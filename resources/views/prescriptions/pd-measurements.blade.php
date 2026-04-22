@extends('layouts.app')
@section('title','📏 PD Measurements')
@section('content')
<div class="page-header"><div><div class="page-title">📏 PD Measurements</div></div></div>
<div class="card card-pad" style="max-width:540px;">
  <p style="color:var(--text-3);font-size:13px;">Pupillary distance records are included in prescriptions.</p>
  <a href="{{ route('prescriptions.index') }}" class="btn btn-primary btn-sm" style="margin-top:12px;">Go to section →</a>
</div>
@endsection