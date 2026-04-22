@extends('layouts.app')
@section('title','Edit Employee')
@section('content')
<div class="page-header">
  <div><div class="page-title">👔 Edit Employee: {{ $employee->name }}</div></div>
  <a href="{{ route('employees.index') }}" class="btn btn-ghost btn-sm">← Back</a>
</div>
<div style="max-width:700px;">
  <div class="card card-pad">
    <form method="post" action="{{ route('employees.update', $employee->id) }}">
      @csrf
      @method('PUT')
      <div class="section-title">Personal Information</div>
      <div class="input-group">
        <div class="field"><label>Full Name *</label><input type="text" name="name" value="{{ old('name', $employee->name) }}" required></div>
        <div class="field"><label>Branch *</label><select name="branch_id" class="select2" required><option value="">Select branch</option>@foreach($branches as $b)<option value="{{ $b->id }}" {{ old('branch_id', $employee->branch_id)==$b->id?'selected':'' }}>{{ $b->name }}</option>@endforeach</select></div>
      </div>
      <div class="input-group">
        <div class="field"><label>Role *</label><select name="role" required style="width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-md);padding:10px 14px;font-size:13px;color:var(--text-1);outline:none;min-height:44px;"><option value="sales_staff" {{ old('role', $employee->role)=='sales_staff'?'selected':'' }}>Sales Staff</option><option value="optometrist" {{ old('role', $employee->role)=='optometrist'?'selected':'' }}>Optometrist</option><option value="admin" {{ old('role', $employee->role)=='admin'?'selected':'' }}>Admin</option><option value="accountant" {{ old('role', $employee->role)=='accountant'?'selected':'' }}>Accountant</option><option value="technician" {{ old('role', $employee->role)=='technician'?'selected':'' }}>Technician</option></select></div>
        <div class="field"><label>Designation</label><input type="text" name="designation" value="{{ old('designation', $employee->designation) }}" placeholder="e.g. Optometrist, Sales Manager"></div>
      </div>
      <div class="input-group">
        <div class="field"><label>Phone</label><input type="tel" name="phone" value="{{ old('phone', $employee->phone) }}"></div>
        <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email', $employee->email) }}"></div>
      </div>
      <div class="input-group">
        <div class="field"><label>Joining Date</label><input type="date" name="date_of_joining" value="{{ old('date_of_joining', $employee->date_of_joining?->format('Y-m-d')) }}"></div>
        <div class="field"><label>Salary</label><input type="number" step="0.01" name="salary" value="{{ old('salary', $employee->salary) }}"></div>
      </div>

      <div class="divider"></div>
      <div class="section-title">Login Credentials</div>
      <p style="font-size:12px;color:var(--text-3);margin-bottom:12px;">Allow this employee to log in to the system with a username and password.</p>
      <div class="input-group">
        <div class="field">
          <label>Username <span style="font-size:10px;color:var(--text-3);">(min 3 chars, letters/numbers only)</span></label>
          <input type="text" name="username" value="{{ old('username', $employee->username) }}" minlength="3" pattern="[a-zA-Z0-9]+" title="Letters and numbers only" placeholder="e.g. sakkir">
        </div>
        <div class="field">
          <label>Password <span style="font-size:10px;color:var(--text-3);">(min 6 chars)</span></label>
          <input type="password" name="password" minlength="6" placeholder="Leave blank to keep current password">
        </div>
      </div>

      <div class="divider"></div>
      <div class="section-title">Permissions</div>
      <div style="display:flex;gap:20px;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:8px;padding:12px 16px;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-md);cursor:pointer;">
          <input type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $employee->is_active)?'checked':'' }} style="width:18px;height:18px;accent-color:var(--c-primary);">
          <label for="is_active" style="font-size:13px;font-weight:600;color:var(--text-1);cursor:pointer;">Active Employee</label>
        </div>
        <div style="display:flex;align-items:center;gap:8px;padding:12px 16px;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-md);cursor:pointer;">
          <input type="checkbox" name="is_sales_person" value="1" id="is_sales_person" {{ old('is_sales_person', $employee->is_sales_person)?'checked':'' }} style="width:18px;height:18px;accent-color:var(--c-teal);">
          <label for="is_sales_person" style="font-size:13px;font-weight:600;color:var(--text-1);cursor:pointer;">Enable as Sales Person <span style="font-size:11px;color:var(--text-3);">(appears in Sales Order dropdown)</span></label>
        </div>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;">
        <a href="{{ route('employees.index') }}" class="btn btn-ghost">Cancel</a>
        <button type="submit" class="btn btn-primary">✓ Update Employee</button>
      </div>
    </form>
  </div>
</div>
@endsection
