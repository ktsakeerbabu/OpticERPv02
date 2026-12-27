@extends('layouts.app')
@section('title','Customers')

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">👥 Customers</div>
    <div class="page-sub">{{ $customers->total() ?? '' }} registered customers</div>
  </div>
  <a href="{{ route('customers.create') }}" class="btn btn-primary">+ Add Customer</a>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead>
        <tr>
          <th>Code</th>
          <th>Name</th>
          <th>Phone</th>
          <th>Email</th>
          <th>DOB</th>
          <th>Gender</th>
          <th style="text-align:right;">Balance</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @foreach($customers as $c)
        <tr>
          <td><span class="badge badge-gray">{{ $c->code }}</span></td>
          <td style="font-weight:600;">
            <div style="display:flex;align-items:center;gap:8px;">
              <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--c-primary),var(--c-teal));display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:700;flex-shrink:0;">{{ strtoupper(substr($c->name,0,1)) }}</div>
              {{ $c->name }}
            </div>
          </td>
          <td>{{ $c->phone ?? '—' }}</td>
          <td>{{ $c->email ?? '—' }}</td>
          <td>{{ $c->dob ? \Carbon\Carbon::parse($c->dob)->format('d M Y') : '—' }}</td>
          <td>{{ $c->gender ? ucfirst($c->gender) : '—' }}</td>
          <td style="text-align:right;">
            <span style="color:{{ ($c->current_balance??0) > 0 ? 'var(--c-red)' : 'var(--c-green)' }};font-weight:600;">
              QR {{ number_format($c->current_balance ?? 0, 2) }}
            </span>
          </td>
          <td>
            <a href="{{ route('party.customer.ledger', $c) }}" class="btn btn-ghost btn-sm">Ledger</a>
            <a href="{{ route('sales.orders.create') }}?customer={{ $c->id }}" class="btn btn-primary btn-sm">+ Order</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="padding:16px;">{{ $customers->links() }}</div>
</div>
@endsection
