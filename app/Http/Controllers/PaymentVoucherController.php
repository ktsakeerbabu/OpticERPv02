<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Branch;
use App\Models\PaymentVoucher;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentVoucherController extends Controller
{
    public function index()
    {
        $vouchers = PaymentVoucher::with(['branch', 'cashBankAccount', 'supplier', 'payToAccount'])
            ->latest('voucher_date')
            ->latest('id')
            ->paginate(20);

        return view('payment-vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $accounts = Account::active()->orderBy('code')->get();
        $cashBankAccounts = Account::active()
            ->where('type', 'asset')
            ->where(function ($query) {
                $query->where('name', 'like', '%bank%')
                    ->orWhere('name', 'like', '%cash%')
                    ->orWhere('subtype', 'like', '%bank%')
                    ->orWhere('subtype', 'like', '%cash%');
            })
            ->orderBy('code')
            ->get();

        if ($cashBankAccounts->isEmpty()) {
            $cashBankAccounts = Account::active()->where('type', 'asset')->orderBy('code')->get();
        }

        return view('payment-vouchers.create', [
            'branches' => $branches,
            'suppliers' => $suppliers,
            'accounts' => $accounts,
            'cashBankAccounts' => $cashBankAccounts,
            'nextDocNo' => $this->generateDocNo(),
            'voucher' => null,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        return $this->persistVoucher($request);
    }

    public function edit(PaymentVoucher $paymentVoucher)
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $accounts = Account::active()->orderBy('code')->get();
        $cashBankAccounts = Account::active()
            ->where('type', 'asset')
            ->where(function ($query) {
                $query->where('name', 'like', '%bank%')
                    ->orWhere('name', 'like', '%cash%')
                    ->orWhere('subtype', 'like', '%bank%')
                    ->orWhere('subtype', 'like', '%cash%');
            })
            ->orderBy('code')
            ->get();

        if ($cashBankAccounts->isEmpty()) {
            $cashBankAccounts = Account::active()->where('type', 'asset')->orderBy('code')->get();
        }

        $paymentVoucher->load('items');

        return view('payment-vouchers.create', [
            'branches' => $branches,
            'suppliers' => $suppliers,
            'accounts' => $accounts,
            'cashBankAccounts' => $cashBankAccounts,
            'nextDocNo' => $paymentVoucher->doc_no,
            'voucher' => $paymentVoucher,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, PaymentVoucher $paymentVoucher)
    {
        if ($paymentVoucher->status === 'posted') {
            return back()->with('error', 'Posted voucher cannot be edited.');
        }

        return $this->persistVoucher($request, $paymentVoucher);
    }

    public function destroy(PaymentVoucher $paymentVoucher)
    {
        if ($paymentVoucher->status === 'posted') {
            return back()->with('error', 'Posted voucher cannot be deleted.');
        }

        $paymentVoucher->delete();
        return redirect()->route('payment-vouchers.index')->with('success', 'Payment voucher deleted.');
    }

    public function print(PaymentVoucher $paymentVoucher)
    {
        $paymentVoucher->load(['branch', 'supplier', 'payToAccount', 'cashBankAccount', 'items.account', 'items.subAccount', 'journals.account']);
        return view('payment-vouchers.print', compact('paymentVoucher'));
    }

    public function report(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to = $request->get('to', now()->toDateString());
        $branchId = $request->get('branch_id');
        $status = $request->get('status');

        $query = PaymentVoucher::with(['branch', 'cashBankAccount', 'supplier', 'payToAccount'])
            ->whereBetween('voucher_date', [$from, $to]);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        if ($status) {
            $query->where('status', $status);
        }

        $rows = $query->latest('voucher_date')->latest('id')->get();

        if ($request->get('export') === 'csv') {
            return $this->exportCsv($rows);
        }

        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $total = $rows->sum('net_amount');

        return view('payment-vouchers.report', compact('rows', 'branches', 'from', 'to', 'branchId', 'status', 'total'));
    }

    public function show(PaymentVoucher $paymentVoucher)
    {
        $paymentVoucher->load(['branch', 'supplier', 'payToAccount', 'cashBankAccount', 'items.account', 'items.subAccount', 'journals.account']);
        return view('payment-vouchers.show', compact('paymentVoucher'));
    }

    private function persistVoucher(Request $request, ?PaymentVoucher $voucher = null)
    {
        $validated = $request->validate([
            'voucher_date' => ['required', 'date'],
            'branch_id' => ['required', 'exists:branches,id'],
            'pay_to_type' => ['required', 'in:supplier,account,other'],
            'pay_to_supplier_id' => ['nullable', 'exists:suppliers,id'],
            'pay_to_account_id' => ['nullable', 'exists:accounts,id'],
            'pay_to_name' => ['nullable', 'string', 'max:255'],
            'cash_bank_account_id' => ['required', 'exists:accounts,id'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'memo' => ['nullable', 'string'],
            'is_pdc' => ['nullable', 'boolean'],
            'cheque_date' => ['nullable', 'date'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.account_id' => ['required', 'exists:accounts,id'],
            'items.*.sub_account_id' => ['nullable', 'exists:accounts,id'],
            'items.*.job_project' => ['nullable', 'string', 'max:100'],
            'items.*.cost_center' => ['nullable', 'string', 'max:100'],
            'items.*.memo' => ['nullable', 'string', 'max:255'],
            'items.*.amount' => ['required', 'numeric', 'min:0.01'],
            'save_mode' => ['nullable', 'in:draft,posted'],
        ]);

        if ($validated['pay_to_type'] === 'supplier' && empty($validated['pay_to_supplier_id'])) {
            return back()->withInput()->with('error', 'Please select a supplier for Pay To.');
        }
        if ($validated['pay_to_type'] === 'account' && empty($validated['pay_to_account_id'])) {
            return back()->withInput()->with('error', 'Please select an account for Pay To.');
        }
        if ($validated['pay_to_type'] === 'other' && empty($validated['pay_to_name'])) {
            return back()->withInput()->with('error', 'Please enter Pay To name.');
        }
        if (($validated['is_pdc'] ?? false) && empty($validated['cheque_date'])) {
            return back()->withInput()->with('error', 'Cheque date is required for PDC payments.');
        }

        $totalAmount = collect($validated['items'])->sum(fn ($item) => (float) $item['amount']);
        $taxAmount = (float) ($validated['tax_amount'] ?? 0);
        $netAmount = $totalAmount + $taxAmount;
        $status = $validated['save_mode'] ?? 'posted';

        DB::transaction(function () use ($validated, $totalAmount, $taxAmount, $netAmount, $status, $voucher) {
            $voucherData = [
                'voucher_date' => $validated['voucher_date'],
                'branch_id' => $validated['branch_id'],
                'pay_to_type' => $validated['pay_to_type'],
                'pay_to_supplier_id' => $validated['pay_to_type'] === 'supplier' ? ($validated['pay_to_supplier_id'] ?? null) : null,
                'pay_to_account_id' => $validated['pay_to_type'] === 'account' ? ($validated['pay_to_account_id'] ?? null) : null,
                'pay_to_name' => $validated['pay_to_type'] === 'other' ? ($validated['pay_to_name'] ?? null) : null,
                'cash_bank_account_id' => $validated['cash_bank_account_id'],
                'reference_no' => $validated['reference_no'] ?? null,
                'memo' => $validated['memo'] ?? null,
                'is_pdc' => (bool) ($validated['is_pdc'] ?? false),
                'cheque_date' => $validated['cheque_date'] ?? null,
                'total_amount' => $totalAmount,
                'tax_amount' => $taxAmount,
                'net_amount' => $netAmount,
                'status' => $status,
                'posted_at' => $status === 'posted' ? now() : null,
                'posted_by' => $status === 'posted' ? auth()->id() : null,
                'created_by' => auth()->id(),
            ];

            if ($voucher) {
                $voucher->update($voucherData);
                $voucher->items()->delete();
                $voucher->journals()->delete();
            } else {
                $voucherData['doc_no'] = $this->generateDocNo();
                $voucher = PaymentVoucher::create($voucherData);
            }

            foreach ($validated['items'] as $item) {
                $voucher->items()->create([
                    'account_id' => $item['account_id'],
                    'sub_account_id' => $item['sub_account_id'] ?? null,
                    'job_project' => $item['job_project'] ?? null,
                    'cost_center' => $item['cost_center'] ?? null,
                    'memo' => $item['memo'] ?? null,
                    'amount' => $item['amount'],
                ]);
            }

            if ($status === 'posted') {
                foreach ($voucher->items as $item) {
                    $voucher->journals()->create([
                        'account_id' => $item->account_id,
                        'debit' => $item->amount,
                        'credit' => 0,
                        'narration' => $item->memo ?: $voucher->memo,
                    ]);
                }

                if ($taxAmount > 0) {
                    $voucher->journals()->create([
                        'account_id' => $voucher->cash_bank_account_id,
                        'debit' => $taxAmount,
                        'credit' => 0,
                        'narration' => 'Tax part of voucher ' . $voucher->doc_no,
                    ]);
                }

                $voucher->journals()->create([
                    'account_id' => $voucher->cash_bank_account_id,
                    'debit' => 0,
                    'credit' => $netAmount,
                    'narration' => 'Cash/Bank payment for voucher ' . $voucher->doc_no,
                ]);

                // Update Supplier current balance if pay_to_type is supplier
                if ($voucher->pay_to_type === 'supplier' && $voucher->pay_to_supplier_id) {
                    $supplier = Supplier::find($voucher->pay_to_supplier_id);
                    if ($supplier) {
                        $supplier->decrement('current_balance', $netAmount);
                    }
                }
            }
        });

        return redirect()->route('payment-vouchers.index')->with('success', 'Payment voucher ' . ($status === 'draft' ? 'saved as draft.' : 'posted successfully.'));
    }

    private function generateDocNo(): string
    {
        $todayPrefix = 'PV-' . now()->format('Ymd') . '-';
        $lastDoc = PaymentVoucher::where('doc_no', 'like', $todayPrefix . '%')->latest('id')->value('doc_no');

        $seq = 1;
        if ($lastDoc) {
            $lastSeq = (int) substr($lastDoc, strrpos($lastDoc, '-') + 1);
            $seq = $lastSeq + 1;
        }

        return $todayPrefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    private function exportCsv($rows): StreamedResponse
    {
        $filename = 'payment_vouchers_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Doc No', 'Date', 'Branch', 'Pay To', 'Cash/Bank Account', 'Status', 'Total', 'Tax', 'Net']);

            foreach ($rows as $row) {
                $payTo = $row->pay_to_type === 'supplier'
                    ? ($row->supplier?->name ?? '')
                    : ($row->pay_to_type === 'account' ? ($row->payToAccount?->name ?? '') : ($row->pay_to_name ?? ''));

                fputcsv($out, [
                    $row->doc_no,
                    optional($row->voucher_date)->format('Y-m-d'),
                    $row->branch?->name,
                    $payTo,
                    $row->cashBankAccount?->name,
                    strtoupper($row->status),
                    (float) $row->total_amount,
                    (float) $row->tax_amount,
                    (float) $row->net_amount,
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
