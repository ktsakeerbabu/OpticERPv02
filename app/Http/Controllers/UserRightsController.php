<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use App\Models\Permission;
use Illuminate\Http\Request;

class UserRightsController extends Controller
{
    public function edit($userId)
    {
        $this->ensureDefaultPermissions();

        $user = User::findOrFail($userId);
        $permissions = Permission::orderBy('module_name')->get();
        $users = User::where('id', '!=', $user->id)->orderBy('name')->get();
        $staffUsers = User::orderBy('name')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $userPermissions = $user->permissions->keyBy('id');
        $selectedLocations = $user->locations()->pluck('branches.id')->toArray();

        return view('auth.user-rights', compact('user', 'permissions', 'userPermissions', 'users', 'staffUsers', 'branches', 'selectedLocations'));
    }

    public function update(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        $validated = $request->validate([
            'role' => ['required', 'in:admin,user,supervisor'],
            'allowed_discount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'location_type' => ['required', 'in:all,multi,one'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'location_ids' => ['nullable', 'array'],
            'location_ids.*' => ['exists:branches,id'],
            'copy_from_user_id' => ['nullable', 'exists:users,id'],
            'apply_role_defaults' => ['nullable', 'boolean'],
        ]);

        $user->update([
            'role' => $validated['role'],
            'allowed_discount' => (float) ($validated['allowed_discount'] ?? 0),
            'location_type' => $validated['location_type'],
            'branch_id' => $validated['location_type'] === 'one' ? ($validated['branch_id'] ?? null) : $user->branch_id,
        ]);

        if ($validated['location_type'] === 'multi') {
            $user->locations()->sync($validated['location_ids'] ?? []);
        } elseif ($validated['location_type'] === 'one' && !empty($validated['branch_id'])) {
            $user->locations()->sync([$validated['branch_id']]);
        } else {
            $user->locations()->sync([]);
        }

        $syncData = [];
        if (!empty($validated['copy_from_user_id'])) {
            $fromUser = User::find($validated['copy_from_user_id']);
            foreach ($fromUser?->permissions ?? [] as $perm) {
                $syncData[$perm->id] = [
                    'can_view' => (bool) ($perm->pivot->can_view ?? true),
                    'can_add' => (bool) $perm->pivot->can_add,
                    'can_edit' => (bool) $perm->pivot->can_edit,
                    'can_delete' => (bool) $perm->pivot->can_delete,
                    'can_print' => (bool) $perm->pivot->can_print,
                    'can_approve' => (bool) ($perm->pivot->can_approve ?? false),
                    'can_post' => (bool) ($perm->pivot->can_post ?? false),
                ];
            }
        } elseif ($request->boolean('apply_role_defaults')) {
            $syncData = $this->roleDefaultSyncData($validated['role']);
        } elseif ($request->has('permissions')) {
            foreach ($request->permissions as $permissionId => $rights) {
                $syncData[$permissionId] = [
                    'can_view' => isset($rights['view']),
                    'can_add' => isset($rights['add']),
                    'can_edit' => isset($rights['edit']),
                    'can_delete' => isset($rights['delete']),
                    'can_print' => isset($rights['print']),
                    'can_approve' => isset($rights['approve']),
                    'can_post' => isset($rights['post']),
                ];
            }
        }

        $user->permissions()->sync($syncData);

        return back()->with('success', 'User rights updated successfully.');
    }

    private function roleDefaultSyncData(string $role): array
    {
        $data = [];
        $permissions = Permission::all();
        foreach ($permissions as $permission) {
            $module = strtolower($permission->module_name);
            if ($role === 'admin') {
                $data[$permission->id] = ['can_add' => true, 'can_edit' => true, 'can_delete' => true, 'can_print' => true];
                $data[$permission->id] += ['can_view' => true, 'can_approve' => true, 'can_post' => true];
                continue;
            }

            if ($role === 'supervisor') {
                $isSensitive = str_contains($module, 'security') || str_contains($module, 'company');
                $data[$permission->id] = [
                    'can_view' => true,
                    'can_add' => !$isSensitive,
                    'can_edit' => !$isSensitive,
                    'can_delete' => false,
                    'can_print' => true,
                    'can_approve' => !$isSensitive,
                    'can_post' => !$isSensitive,
                ];
                continue;
            }

            // user
            $canAdd = str_contains($module, 'sales') || str_contains($module, 'pos') || str_contains($module, 'purchase');
            $data[$permission->id] = [
                'can_view' => !str_contains($module, 'security'),
                'can_add' => $canAdd,
                'can_edit' => false,
                'can_delete' => false,
                'can_print' => $canAdd,
                'can_approve' => false,
                'can_post' => false,
            ];
        }

        return $data;
    }

    private function ensureDefaultPermissions(): void
    {
        $defaults = [
            'Edit Company Details',
            'Login Security',
            'Sales Order',
            'POS',
            'Purchase',
            'Customer Master',
            'Supplier Master',
            'Inventory',
            'Accounts',
            'Reports',
            'Payment Voucher',
            'Voucher Management',
            'User Rights',
            'Financial Reports',
            'Cash and Bank',
            'Petty Cash',
            'Customer Accounting',
            'Supplier Accounting',
            'Sales Accounting',
            'Purchase Accounting',
            'Category Account Mapping',
            'Bank Reconciliation',
            'Journal Entry',
            'Financial Years',
            'Employee Management',
            'Branch Management',
        ];

        foreach ($defaults as $moduleName) {
            Permission::firstOrCreate(['module_name' => $moduleName]);
        }
    }
}
