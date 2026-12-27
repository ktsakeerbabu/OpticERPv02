<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModulePermission
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user) {
            return $next($request);
        }

        $routeName = (string) ($request->route()?->getName() ?? '');
        if ($routeName === '' || in_array($routeName, ['dashboard', 'login', 'login.submit', 'logout', 'password.change', 'password.update'], true)) {
            return $next($request);
        }

        if (str_starts_with($routeName, 'user-rights.') && ($user->role ?? 'user') !== 'admin') {
            abort(403, 'Only an administrator can manage user rights.');
        }

        if (($user->role ?? 'user') === 'admin') {
            return $next($request);
        }

        $module = $this->moduleFor($routeName);
        if (!$module) {
            abort(403, 'This module is not enabled for your account.');
        }

        $action = $this->actionFor($request, $routeName);
        abort_unless($user->hasPermission($module, $action), 403, 'You do not have permission to access this module.');

        return $next($request);
    }

    private function moduleFor(string $routeName): ?string
    {
        return match (true) {
            str_starts_with($routeName, 'sales.pos') => 'POS',
            str_starts_with($routeName, 'sales.') => 'Sales Order',
            str_starts_with($routeName, 'customers.') => 'Customer Master',
            str_starts_with($routeName, 'prescriptions.') => 'Customer Master',
            str_starts_with($routeName, 'lab-jobs.') => 'Sales Order',
            str_starts_with($routeName, 'products.') || str_starts_with($routeName, 'inventory.') || str_starts_with($routeName, 'barcode.') => 'Inventory',
            str_starts_with($routeName, 'purchases.') => 'Purchase',
            str_starts_with($routeName, 'suppliers.') || str_starts_with($routeName, 'party.') => 'Supplier Master',
            str_starts_with($routeName, 'reports.sales.') || str_starts_with($routeName, 'reports.') => 'Reports',
            str_starts_with($routeName, 'financial-reports.') => 'Financial Reports',
            str_starts_with($routeName, 'payment-vouchers.') => 'Payment Voucher',
            str_starts_with($routeName, 'vouchers.') => 'Voucher Management',
            str_starts_with($routeName, 'accounts.') || str_starts_with($routeName, 'expenses.') || str_starts_with($routeName, 'accounting.') => 'Accounts',
            str_starts_with($routeName, 'cash-bank.') || str_starts_with($routeName, 'petty-cash.') => 'Cash and Bank',
            str_starts_with($routeName, 'card-reconciliations.') => 'Bank Reconciliation',
            str_starts_with($routeName, 'employees.') => 'Employee Management',
            str_starts_with($routeName, 'branches.') => 'Branch Management',
            str_starts_with($routeName, 'settings.') => 'Edit Company Details',
            default => null,
        };
    }

    private function actionFor(Request $request, string $routeName): string
    {
        if (str_ends_with($routeName, '.approve') || str_ends_with($routeName, '.reject')) {
            return 'approve';
        }
        if (str_ends_with($routeName, '.post')) {
            return 'post';
        }
        if ($request->isMethod('DELETE')) {
            return 'delete';
        }
        if ($request->isMethod('PUT') || $request->isMethod('PATCH')) {
            return 'edit';
        }
        if ($request->isMethod('POST')) {
            return 'add';
        }

        return 'view';
    }
}
