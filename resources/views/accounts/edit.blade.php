@extends('layouts.app')
@section('title','Edit Account')
@section('content')<div class="page-header"><div><div class="page-title">Edit Account: {{ $account->code }} - {{ $account->name }}</div><div class="page-sub">Update account configuration</div></div></div><div class="card card-pad" style="max-width:900px"><form action="{{ route('accounts.update',$account) }}" method="POST">@include('accounts._form')</form></div>@endsection
