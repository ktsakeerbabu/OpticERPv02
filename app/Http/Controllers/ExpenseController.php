<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Expense;
use App\Models\Account;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with(['branch', 'account'])->latest('expense_date')->paginate(25);
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $branches = Branch::all();
        // Get only expense type accounts for the dropdown
        $accounts = Account::where('type', 'expense')->orderBy('code')->get();
        return view('expenses.create', compact('branches', 'accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id'    => 'required|exists:branches,id',
            'account_id'   => 'required|exists:accounts,id',
            'amount'       => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'description'  => 'nullable|string|max:255',
        ]);

        Expense::create($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense recorded successfully.');
    }
}
