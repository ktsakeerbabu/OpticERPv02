<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Branch;
use App\Models\CardReconciliation;
use App\Models\CardTransaction;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CardReconciliationController extends Controller
{
    public function index()
    {
        $rows = CardReconciliation::with(['bank', 'location'])->latest('date')->latest('id')->paginate(20);
        return view('card-reconciliations.index', compact('rows'));
    }

    public function create(Request $request)
    {
        $this->syncCardTransactionsFromSales();
        $banks = Account::active()->where('type', 'asset')->orderBy('code')->get();
        $expenseAccounts = Account::active()->where('type', 'expense')->orderBy('code')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        $transactions = CardTransaction::query()->where('is_reconciled', false)
            ->when($request->filled('from'), fn($q) => $q->whereDate('date', '>=', $request->from))
            ->when($request->filled('to'), fn($q) => $q->whereDate('date', '<=', $request->to))
            ->when($request->filled('location_id'), fn($q) => $q->where('branch_id', $request->location_id))
            ->when($request->filled('card_type'), fn($q) => $q->where('card_type', $request->card_type))
            ->orderBy('date')->get();

        $total = (float) $transactions->sum('amount');
        return view('card-reconciliations.create', [
            'transactions' => $transactions,
            'banks' => $banks,
            'expenseAccounts' => $expenseAccounts,
            'branches' => $branches,
            'nextDocNo' => $this->nextDocNo(),
            'total' => $total,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'bank_id' => ['required', 'exists:accounts,id'],
            'commission_account_id' => ['nullable', 'exists:accounts,id'],
            'location_id' => ['required', 'exists:branches,id'],
            'card_type' => ['nullable', 'string', 'max:30'],
            'memo' => ['nullable', 'string'],
            'commission_percent' => ['nullable', 'numeric', 'min:0'],
            'commission_amount' => ['nullable', 'numeric', 'min:0'],
            'adjustment' => ['nullable', 'numeric'],
            'transactions' => ['required', 'array', 'min:1'],
            'transactions.*' => ['exists:card_transactions,id'],
        ]);

        DB::transaction(function () use ($validated) {
            $txns = CardTransaction::whereIn('id', $validated['transactions'])->where('is_reconciled', false)->get();
            $total = (float) $txns->sum('amount');
            $commissionAmount = (float) ($validated['commission_amount'] ?? 0);
            $adjustment = (float) ($validated['adjustment'] ?? 0);
            $net = $total - $commissionAmount - $adjustment;

            $rec = CardReconciliation::create([
                'doc_no' => $this->nextDocNo(),
                'date' => $validated['date'],
                'bank_id' => $validated['bank_id'],
                'commission_account_id' => $validated['commission_account_id'] ?? null,
                'location_id' => $validated['location_id'],
                'card_type' => $validated['card_type'] ?? null,
                'memo' => $validated['memo'] ?? null,
                'total_amount' => $total,
                'commission_amount' => $commissionAmount,
                'adjustment' => $adjustment,
                'net_amount' => $net,
                'commission_percent' => (float) ($validated['commission_percent'] ?? 0),
                'status' => 'posted',
                'created_by' => auth()->id(),
            ]);

            foreach ($txns as $t) {
                $rec->items()->create([
                    'transaction_id' => $t->id,
                    'amount' => $t->amount,
                ]);
                $t->update(['is_reconciled' => true]);
            }
        });

        return redirect()->route('card-reconciliations.index')->with('success', 'Card reconciliation saved.');
    }

    public function show(CardReconciliation $cardReconciliation)
    {
        $cardReconciliation->load(['bank', 'location', 'commissionAccount', 'items.transaction']);
        return view('card-reconciliations.show', ['rec' => $cardReconciliation]);
    }

    public function destroy(CardReconciliation $cardReconciliation)
    {
        DB::transaction(function () use ($cardReconciliation) {
            foreach ($cardReconciliation->items as $item) {
                $item->transaction?->update(['is_reconciled' => false]);
            }
            $cardReconciliation->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Reconciliation cancelled and transactions reopened.');
    }

    private function nextDocNo(): string
    {
        $last = CardReconciliation::max('id') ?? 0;
        return 'CR-' . now()->format('Ymd') . '-' . str_pad((string)($last + 1), 4, '0', STR_PAD_LEFT);
    }

    private function syncCardTransactionsFromSales(): void
    {
        $sales = Sale::with('customer')
            ->where('status', 'confirmed')
            ->where('by_card', '>', 0)
            ->get();

        foreach ($sales as $sale) {
            CardTransaction::firstOrCreate(
                ['sale_id' => $sale->id],
                [
                    'invoice_no' => $sale->invoice_no,
                    'date' => $sale->invoice_date,
                    'customer_name' => $sale->customer?->name,
                    'card_type' => $sale->card_type ?: 'CARD',
                    'card_last4' => $sale->card_ref_number ? substr(preg_replace('/\D+/', '', (string)$sale->card_ref_number), -4) : null,
                    'amount' => (float) $sale->by_card,
                    'branch_id' => $sale->branch_id,
                    'is_reconciled' => false,
                ]
            );
        }
    }
}
