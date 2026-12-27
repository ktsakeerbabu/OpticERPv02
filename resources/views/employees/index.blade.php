@extends('layouts.app')
@section('title','Employees')
@section('content')
<div class="page-header">
  <div><div class="page-title">👔 Employees</div><div class="page-sub">Staff, roles & login accounts</div></div>
  <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Add Employee</a>
</div>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead>
        <tr>
          <th>Name</th>
          <th>Username</th>
          <th>Role</th>
          <th>Designation</th>
          <th>Branch</th>
          <th>Phone</th>
          <th>Sales Person</th>
          <th>Active</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($employees as $e)
        <tr>
          <td style="font-weight:600;">
            <div style="display:flex;align-items:center;gap:8px;">
              <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--c-primary),var(--c-teal));display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0;">{{ strtoupper(substr($e->name,0,1)) }}</div>
              {{ $e->name }}
            </div>
          </td>
          <td><span style="font-family:monospace;font-size:12px;background:var(--bg);padding:2px 8px;border-radius:6px;">{{ $e->username ?? '—' }}</span></td>
          <td>
            @php $rc=['admin'=>'badge-red','optometrist'=>'badge-teal','sales_staff'=>'badge-blue','accountant'=>'badge-orange','technician'=>'badge-gray'][$e->role??'sales_staff']??'badge-gray'; @endphp
            <span class="badge {{ $rc }}">{{ ucwords(str_replace('_',' ',$e->role??'—')) }}</span>
          </td>
          <td>{{ $e->designation ?? '—' }}</td>
          <td>{{ $e->branch?->name ?? '—' }}</td>
          <td>{{ $e->phone ?? '—' }}</td>
          <td style="text-align:center;">
            @if($e->is_sales_person)
              <span class="badge badge-green">✓ Yes</span>
            @else
              <span style="color:var(--text-3);font-size:12px;">—</span>
            @endif
          </td>
          <td><span class="badge {{ $e->is_active?'badge-green':'badge-red' }}">{{ $e->is_active?'Active':'Inactive' }}</span></td>
          <td>
            <div style="display:flex;gap:5px;">
              @if($e->user)
              <a href="{{ route('user-rights.edit', $e->user->id) }}" class="btn btn-ghost btn-sm" title="Manage Rights">🛡️ Rights</a>
              @else
              <span class="btn btn-ghost btn-sm" style="opacity:.5;cursor:not-allowed;" title="No login account linked">🛡️ No Login</span>
              @endif
              <a href="{{ route('employees.edit', $e->id) }}" class="btn btn-ghost btn-sm">Edit</a>
              <form method="POST" action="{{ route('employees.destroy', $e->id) }}" onsubmit="return confirm('Are you sure you want to delete this employee?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-red btn-sm">Delete</button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
