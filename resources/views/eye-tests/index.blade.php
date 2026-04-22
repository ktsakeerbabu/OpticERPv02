@extends('layouts.app')
@section('title','👁 Eye Test Records')
@section('content')
<div class="page-header"><div><div class="page-title">👁 Eye Test Records</div></div></div>
<div class="card card-pad" style="max-width:540px;">
  <p style="color:var(--text-3);font-size:13px;">Eye test records can be managed through the Prescriptions module.</p>
  <a href="{{ route('prescriptions.index') }}" class="btn btn-primary btn-sm" style="margin-top:12px;">Go to section →</a>
</div>
@endsection