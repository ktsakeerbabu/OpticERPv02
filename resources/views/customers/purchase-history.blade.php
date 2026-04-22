@extends('layouts.app')
@section('title','📋 Customer Purchase History')
@section('content')
<div class="page-header"><div><div class="page-title">📋 Customer Purchase History</div></div></div>
<div class="card card-pad" style="max-width:540px;">
  <p style="color:var(--text-3);font-size:13px;">Purchase history by customer.</p>
  <a href="{{ route('reports.customer-purchases') }}" class="btn btn-primary btn-sm" style="margin-top:12px;">Go to section →</a>
</div>
@endsection