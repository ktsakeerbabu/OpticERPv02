<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::with('parent')->orderBy('code')->get();
        return view('accounts.index', compact('accounts'));
    }

    public function chart()
    {
        $rootAccounts = Account::whereNull('parent_id')->with('descendants')->orderBy('code')->get();
        return view('accounts.chart', compact('rootAccounts'));
    }

    public function banks()
    {
        // Find the "Bank Accounts" parent or root bank accounts
        $bankParent = Account::where('name', 'Bank Accounts')->first();
        
        $query = Account::query();
        if ($bankParent) {
            $query->where('parent_id', $bankParent->id)
                  ->orWhere('id', $bankParent->id);
        } else {
            $query->where('name', 'like', '%Bank%')
                  ->orWhere('subtype', 'like', '%Bank%');
        }

        $bankAccounts = $query->orderBy('code')->get();
        return view('accounts.banks', compact('bankAccounts'));
    }

    public function create()
    {
        $parents = Account::orderBy('code')->get();
        $baseCurrency = \App\Models\Setting::get('currency.base_currency', 'QAR');
        return view('accounts.create', compact('parents', 'baseCurrency'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:accounts,code',
            'type' => 'required|in:asset,liability,equity,revenue,expense',
            'subtype' => 'nullable|string',
            'parent_id' => 'nullable|exists:accounts,id',
            'currency' => 'required|string|max:10',
        ]);

        Account::create($validated);

        return redirect()->route('accounts.index')->with('success', 'Account created successfully.');
    }

    public function show(Account $account)
    {
        $account->load(['parent', 'children', 'tags', 'creator', 'updater']);
        return view('accounts.show', compact('account'));
    }

    public function edit(Account $account)
    {
        $parents = Account::where('id', '!=', $account->id)->orderBy('code')->get();
        $baseCurrency = \App\Models\Setting::get('currency.base_currency', 'QAR');
        return view('accounts.edit', compact('account', 'parents', 'baseCurrency'));
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:accounts,code,' . $account->id,
            'type' => 'required|in:asset,liability,equity,revenue,expense',
            'subtype' => 'nullable|string',
            'parent_id' => 'nullable|exists:accounts,id|different:id',
            'currency' => 'required|string|max:10',
            'is_active' => 'boolean',
        ]);

        $account->update($validated);

        return redirect()->route('accounts.index')->with('success', 'Account updated successfully.');
    }

    public function destroy(Account $account)
    {
        if ($account->is_system) {
            return back()->with('error', 'System accounts cannot be deleted.');
        }

        if ($account->children()->exists()) {
            return back()->with('error', 'Cannot delete an account that has sub-accounts.');
        }

        // Add check for transactions here if needed

        $account->delete();

        return redirect()->route('accounts.index')->with('success', 'Account deleted successfully.');
    }
}
