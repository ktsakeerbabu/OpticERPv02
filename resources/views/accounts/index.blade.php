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
  <form method="GET" class="card-pad" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end;border-bottom:1px solid var(--border)">
    <div class="field" style="min-width:230px"><label>Search code or name</label><input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search accounts..."></div>
    <div class="field"><label>Type</label><select name="type"><option value="">All types</option>@foreach($types as $key=>$label)<option value="{{ $key }}" @selected(($filters['type'] ?? '')==$key)>{{ $label }}</option>@endforeach</select></div>
    <div class="field"><label>Status</label><select name="status"><option value="">All</option><option value="active" @selected(($filters['status'] ?? '')=='active')>Active</option><option value="inactive" @selected(($filters['status'] ?? '')=='inactive')>Inactive</option></select></div>
    <button class="btn btn-primary btn-sm">Filter</button><a href="{{ route('accounts.index') }}" class="btn btn-ghost btn-sm">Reset</a>
  </form>
  <div class="table-wrap">
    <table class="erp-table datatable">
      <thead>
        <tr>
          <th>Code</th>
          <th>Name</th>
          <th>Type / Group</th>
          <th>Nature</th>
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
          <td><span class="badge badge-blue">{{ $account->display_type }}</span><small style="display:block;color:var(--text-3)">{{ $account->account_group }}</small></td>
          <td>{{ ucfirst($account->nature) }}</td>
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
              <a href="{{ route('accounts.ledger', $account) }}" class="btn btn-ghost btn-sm">Ledger</a>
              <a href="{{ route('accounts.edit', $account) }}" class="btn btn-ghost btn-sm">Edit</a>
              <form action="{{ route('accounts.toggle', $account) }}" method="POST">@csrf @method('PATCH')<button class="btn btn-ghost btn-sm">{{ $account->is_active ? 'Deactivate' : 'Activate' }}</button></form>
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
