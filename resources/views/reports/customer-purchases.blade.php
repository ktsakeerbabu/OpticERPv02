@extends('layouts.app')
@section('title','👥 Customer Purchases')
@section('content')
<div class="page-header">
  <div><div class="page-title">👥 Customer Purchases</div></div>
  <button onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
</div>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Code</th><th>Customer</th><th>Invoices</th><th>Total Amount</th></tr></thead>
      <tbody>
        @foreach($rows as $r)
        <tr><td>{{ $r->code }}</td><td>{{ $r->name }}</td><td>{{ $r->invoices }}</td><td>{{ $r->amount }}</td></tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection