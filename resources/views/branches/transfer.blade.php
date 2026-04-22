@extends('layouts.app')
@section('title','🔄 Branch Stock Transfer')
@section('content')
<div class="page-header"><div><div class="page-title">🔄 Branch Stock Transfer</div></div></div>
<div class="card card-pad" style="max-width:540px;">
  
  <a href="{{ route('inventory.transfer') }}" class="btn btn-primary btn-sm" style="margin-top:12px;">Go to section →</a>
</div>
@endsection