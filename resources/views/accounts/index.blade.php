@extends('layouts.app')
@section('title','Ledger Accounts')
@section('content')
<div class="page-header">
  <div>
    <div class="page-title">📂 Ledger Accounts</div>
    <div class="page-sub">Manage all accounts in your system</div>
  </div>
  <div class="page-actions">
    <a href="{{ route('accounts.chart') }}" class="btn btn-ghost btn-sm">Tree View</a>
    <a href="{{ route('accounts.create') }}" class="btn btn-primary btn-sm">+ New Account</a>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table datatable">
      <thead>
        <tr>
          <th>Code</th>
          <th>Name</th>
          <th>Type</th>
          <th>Currency</th>
          <th>Parent Account</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($accounts as $account)
        <tr>
          <td><span class="badge badge-gray">{{ $account->code }}</span></td>
          <td style="font-weight: 600;">{{ $account->name }}</td>
          <td>
            <span class="badge {{ match($account->type){'asset'=>'badge-blue','liability'=>'badge-red','equity'=>'badge-purple','revenue'=>'badge-green','expense'=>'badge-orange', default=>'badge-gray'} }}">
              {{ ucfirst($account->type) }}
            </span>
          </td>
          <td><span class="badge badge-teal">{{ $account->currency }}</span></td>
          <td>{{ $account->parent ? $account->parent->name : '-' }}</td>
          <td>
            @if($account->is_active)
              <span class="badge badge-green">Active</span>
            @else
              <span class="badge badge-red">Inactive</span>
            @endif
          </td>
          <td>
            <div style="display:flex;gap:8px;">
              <a href="{{ route('accounts.show', $account) }}" class="btn btn-ghost btn-sm">View</a>
              <a href="{{ route('accounts.edit', $account) }}" class="btn btn-ghost btn-sm">Edit</a>
              @if(!$account->is_system)
              <form action="{{ route('accounts.destroy', $account) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-red btn-sm">Delete</button>
              </form>
              @endif
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $(document).ready(function() {
    $('.datatable').DataTable();
  });
</script>
@endpush