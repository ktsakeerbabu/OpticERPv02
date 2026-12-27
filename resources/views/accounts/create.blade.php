@extends('layouts.app')
@section('title','Create Account')
@section('content')<div class="page-header"><div><div class="page-title">Create Chart of Accounts Entry</div><div class="page-sub">Define hierarchy, posting control, branches and opening balance</div></div></div><div class="card card-pad" style="max-width:900px"><form action="{{ route('accounts.store') }}" method="POST">@include('accounts._form',['account'=>null])</form></div>@endsection
