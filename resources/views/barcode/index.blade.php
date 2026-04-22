@extends('layouts.app')
@section('title','🔖 Barcode Utility')
@section('content')
<div class="page-header"><div><div class="page-title">🔖 Barcode Utility</div></div></div>
<div class="card card-pad" style="max-width:540px;">
  
  <a href="{{ route('inventory.barcode') }}" class="btn btn-primary btn-sm" style="margin-top:12px;">Go to section →</a>
</div>
@endsection