@extends('layouts.app')
@section('title', 'User Rights Management')

@section('content')
<div class="page-header animate-in">
    <div>
        <div class="page-title">User Rights Management</div>
        <div class="page-sub">Assign module-level permissions for {{ $user->name }}</div>
    </div>
    <a href="{{ route('employees.index') }}" class="btn btn-ghost btn-sm">← Back to Employees</a>
</div>

<div class="card animate-in">
    <div class="card-pad" style="border-bottom: 1px solid var(--border); background: var(--bg); display: flex; align-items: center; gap: 15px;">
        <div class="avatar" style="width: 50px; height: 50px; font-size: 20px;">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div>
            <div style="font-weight: 700; font-size: 18px; color: var(--text-1);">{{ $user->name }}</div>
            <div style="font-size: 13px; color: var(--text-3);">Username: {{ $user->username }} | Role: {{ ucfirst($user->role ?? 'user') }}</div>
        </div>
    </div>

    <div class="card-pad" style="border-bottom:1px solid var(--border);">
        <div class="field" style="max-width:520px;margin:0;">
            <label for="staff-user-selector">Select Staff / User</label>
            <select id="staff-user-selector" onchange="if (this.value) window.location.href = this.value;">
                <option value="">Select a staff login to manage rights…</option>
                @foreach($staffUsers as $staffUser)
                    <option value="{{ route('user-rights.edit', $staffUser->id) }}" @selected($staffUser->id === $user->id)>
                        {{ $staffUser->name }}{{ $staffUser->username ? ' ('.$staffUser->username.')' : '' }} — {{ ucfirst($staffUser->role ?? 'user') }}
                    </option>
                @endforeach
            </select>
            <small style="display:block;margin-top:6px;color:var(--text-3);">Choose the staff login first, then update its module and privilege rights below.</small>
        </div>
    </div>

    <form action="{{ url('/user-rights/' . $user->id) }}" method="POST">
        @csrf
        <div class="card-pad" style="border-bottom:1px solid var(--border);">
            <div class="input-group" style="grid-template-columns:repeat(4,minmax(0,1fr));">
                <div class="field">
                    <label>Role</label>
                    <select name="role" required>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                        <option value="supervisor" @selected(old('role', $user->role) === 'supervisor')>Supervisor</option>
                        <option value="user" @selected(old('role', $user->role) === 'user')>User</option>
                    </select>
                </div>
                <div class="field">
                    <label>Allowed Discount (%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="allowed_discount" value="{{ old('allowed_discount', (float)($user->allowed_discount ?? 0)) }}">
                </div>
                <div class="field">
                    <label>Permitted Location Type</label>
                    <select name="location_type" id="location-type" required>
                        <option value="all" @selected(old('location_type', $user->location_type) === 'all')>All</option>
                        <option value="multi" @selected(old('location_type', $user->location_type) === 'multi')>Multi</option>
                        <option value="one" @selected(old('location_type', $user->location_type) === 'one')>One</option>
                    </select>
                </div>
                <div class="field">
                    <label>Copy Permissions From</label>
                    <select name="copy_from_user_id">
                        <option value="">-- Manual / Role Default --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->username }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="input-group" style="grid-template-columns:repeat(2,minmax(0,1fr));">
                <div class="field" id="one-location-wrap">
                    <label>Single Location</label>
                    <select name="branch_id">
                        <option value="">Select branch</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" @selected((int)old('branch_id', $user->branch_id) === $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field" id="multi-location-wrap">
                    <label>Multi Locations</label>
                    <select name="location_ids[]" class="select2" multiple>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(in_array($branch->id, old('location_ids', $selectedLocations ?? [])))>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <label style="display:inline-flex;gap:8px;align-items:center;font-size:12px;color:var(--text-2);">
                <input type="checkbox" name="apply_role_defaults" value="1">
                Apply role-based default permissions
            </label>
        </div>

        <div class="table-wrap">
            <table class="erp-table">
                <thead>
                    <tr>
                        <th style="width: 40%;">Module / Privilege</th>
                        <th style="text-align: center;">View</th>
                        <th style="text-align: center;">Add</th>
                        <th style="text-align: center;">Edit</th>
                        <th style="text-align: center;">Delete</th>
                        <th style="text-align: center;">Print</th>
                        <th style="text-align: center;">Approve</th>
                        <th style="text-align: center;">Post</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($permissions as $perm)
                    <tr>
                        <td style="font-weight: 600; color: var(--text-2);">{{ $perm->module_name }}</td>
                        <td style="text-align: center;">
                            <label class="checkbox-container"><input type="checkbox" name="permissions[{{ $perm->id }}][view]" value="1" {{ isset($userPermissions[$perm->id]) && ($userPermissions[$perm->id]->pivot->can_view ?? true) ? 'checked' : '' }}><span class="checkmark"></span></label>
                        </td>
                        <td style="text-align: center;">
                            <label class="checkbox-container">
                                <input type="checkbox" name="permissions[{{ $perm->id }}][add]" value="1" 
                                    {{ isset($userPermissions[$perm->id]) && $userPermissions[$perm->id]->pivot->can_add ? 'checked' : '' }}>
                                <span class="checkmark"></span>
                            </label>
                        </td>
                        <td style="text-align: center;">
                            <label class="checkbox-container">
                                <input type="checkbox" name="permissions[{{ $perm->id }}][edit]" value="1" 
                                    {{ isset($userPermissions[$perm->id]) && $userPermissions[$perm->id]->pivot->can_edit ? 'checked' : '' }}>
                                <span class="checkmark"></span>
                            </label>
                        </td>
                        <td style="text-align: center;">
                            <label class="checkbox-container">
                                <input type="checkbox" name="permissions[{{ $perm->id }}][delete]" value="1" 
                                    {{ isset($userPermissions[$perm->id]) && $userPermissions[$perm->id]->pivot->can_delete ? 'checked' : '' }}>
                                <span class="checkmark"></span>
                            </label>
                        </td>
                        <td style="text-align: center;">
                            <label class="checkbox-container">
                                <input type="checkbox" name="permissions[{{ $perm->id }}][print]" value="1" 
                                    {{ isset($userPermissions[$perm->id]) && $userPermissions[$perm->id]->pivot->can_print ? 'checked' : '' }}>
                                <span class="checkmark"></span>
                            </label>
                        </td>
                        <td style="text-align: center;"><label class="checkbox-container"><input type="checkbox" name="permissions[{{ $perm->id }}][approve]" value="1" {{ isset($userPermissions[$perm->id]) && ($userPermissions[$perm->id]->pivot->can_approve ?? false) ? 'checked' : '' }}><span class="checkmark"></span></label></td>
                        <td style="text-align: center;"><label class="checkbox-container"><input type="checkbox" name="permissions[{{ $perm->id }}][post]" value="1" {{ isset($userPermissions[$perm->id]) && ($userPermissions[$perm->id]->pivot->can_post ?? false) ? 'checked' : '' }}><span class="checkmark"></span></label></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-pad" style="border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 10px;">
            <a href="{{ route('employees.index') }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary btn-lg">Save Permissions</button>
        </div>
    </form>
</div>

@push('styles')
<style>
.checkbox-container {
    display: inline-block;
    position: relative;
    padding-left: 25px;
    margin-bottom: 20px;
    cursor: pointer;
    font-size: 22px;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}
.checkbox-container input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
    height: 0;
    width: 0;
}
.checkmark {
    position: absolute;
    top: -10px;
    left: 0;
    height: 20px;
    width: 20px;
    background-color: var(--bg-2);
    border: 2px solid var(--border);
    border-radius: 4px;
    transition: all 0.2s ease;
}
.checkbox-container:hover input ~ .checkmark {
    border-color: var(--c-primary);
}
.checkbox-container input:checked ~ .checkmark {
    background-color: var(--c-primary);
    border-color: var(--c-primary);
}
.checkmark:after {
    content: "";
    position: absolute;
    display: none;
}
.checkbox-container input:checked ~ .checkmark:after {
    display: block;
}
.checkbox-container .checkmark:after {
    left: 6px;
    top: 2px;
    width: 5px;
    height: 10px;
    border: solid white;
    border-width: 0 2px 2px 0;
    -webkit-transform: rotate(45deg);
    -ms-transform: rotate(45deg);
    transform: rotate(45deg);
}
</style>
@endpush
@push('scripts')
<script>
    (function () {
        const locationType = document.getElementById('location-type');
        const oneWrap = document.getElementById('one-location-wrap');
        const multiWrap = document.getElementById('multi-location-wrap');

        function toggleLocationInputs() {
            const mode = locationType.value;
            oneWrap.style.display = mode === 'one' ? 'block' : 'none';
            multiWrap.style.display = mode === 'multi' ? 'block' : 'none';
        }

        locationType.addEventListener('change', toggleLocationInputs);
        toggleLocationInputs();
    })();
</script>
@endpush
@endsection
