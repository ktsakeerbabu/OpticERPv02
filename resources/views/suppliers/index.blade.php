@extends('layouts.app')
@section('title','Suppliers')

@section('content')
<div class="page-header">
  <div><div class="page-title">🏭 Suppliers</div><div class="page-sub">Vendor &amp; supplier directory</div></div>
  <a href="{{ route('suppliers.create') }}" class="btn btn-primary">+ Add Supplier</a>
</div>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead><tr><th>Code</th><th>Name</th><th>Phone</th><th>Email</th><th>City</th><th>Status</th><th style="width:80px;text-align:center;">Actions</th></tr></thead>
      <tbody>
        @foreach($suppliers as $s)
        <tr>
          <td><span class="badge badge-gray">{{ $s->code ?? '—' }}</span></td>
          <td style="font-weight:600;">{{ $s->name }}</td>
          <td>{{ $s->phone ?? '—' }}</td>
          <td>{{ $s->email ?? '—' }}</td>
          <td>{{ $s->city ?? '—' }}</td>
          <td><span class="badge {{ $s->is_active ? 'badge-green' : 'badge-red' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span></td>
          <td style="text-align:center;">
            <a href="{{ route('party.supplier.ledger', $s) }}" class="btn btn-ghost btn-sm">Ledger</a>
            <form action="{{ route('suppliers.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this supplier?');" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--c-red);padding:4px 8px;">🗑️</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
