@extends('layouts.app')
@section('title', ($isEdit ? 'Edit' : 'New') . ' Payment Voucher')

@section('content')
<form action="{{ $isEdit ? route('payment-vouchers.update', $voucher) : route('payment-vouchers.store') }}" method="POST" id="voucher-form">
@csrf
@if($isEdit)
@method('PUT')
@endif
<input type="hidden" name="save_mode" id="save-mode" value="{{ old('save_mode', $voucher?->status ?? 'posted') }}">

<div class="page-header animate-in">
    <div>
        <div class="page-title">{{ $isEdit ? 'Edit' : 'New' }} Payment Voucher</div>
        <div class="page-sub">Record supplier, expense, salary, or account payment</div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('payment-vouchers.index') }}" class="btn btn-ghost">Back</a>
        <button type="button" class="btn btn-ghost" id="save-draft-btn">Save Draft</button>
        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update' : 'Post' }} Voucher</button>
    </div>
</div>

<div class="card card-pad animate-in">
    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;" class="voucher-header-grid">
        <div class="field">
            <label>Doc No</label>
            <input type="text" value="{{ $nextDocNo }}" readonly>
        </div>
        <div class="field">
            <label>Date</label>
            <input type="date" name="voucher_date" value="{{ old('voucher_date', optional($voucher?->voucher_date)->format('Y-m-d') ?? date('Y-m-d')) }}" required>
        </div>
        <div class="field">
            <label>Location / Branch</label>
            <select name="branch_id" class="select2" required>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(old('branch_id', $voucher?->branch_id) == $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label>Pay To Type</label>
            <select name="pay_to_type" id="pay-to-type" required>
                <option value="supplier" @selected(old('pay_to_type', $voucher?->pay_to_type) === 'supplier')>Supplier</option>
                <option value="account" @selected(old('pay_to_type', $voucher?->pay_to_type) === 'account')>Account</option>
                <option value="other" @selected(old('pay_to_type', $voucher?->pay_to_type) === 'other')>Other</option>
            </select>
        </div>
        <div class="field" id="pay-to-supplier-wrap">
            <label>Pay To (Supplier)</label>
            <select name="pay_to_supplier_id" class="select2">
                <option value="">Select Supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(old('pay_to_supplier_id', $voucher?->pay_to_supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field hidden" id="pay-to-account-wrap">
            <label>Pay To (Account)</label>
            <select name="pay_to_account_id" class="select2">
                <option value="">Select Account</option>
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}" @selected(old('pay_to_account_id', $voucher?->pay_to_account_id) == $account->id)>[{{ $account->code }}] {{ $account->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field hidden" id="pay-to-name-wrap">
            <label>Pay To (Name)</label>
            <input type="text" name="pay_to_name" value="{{ old('pay_to_name', $voucher?->pay_to_name) }}" placeholder="Enter payee name">
        </div>

        <div class="field">
            <label>Cash / Bank A/C</label>
            <select name="cash_bank_account_id" class="select2" required>
                @foreach($cashBankAccounts as $account)
                    <option value="{{ $account->id }}" @selected(old('cash_bank_account_id', $voucher?->cash_bank_account_id) == $account->id)>[{{ $account->code }}] {{ $account->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label>Reference No (B/Ref#)</label>
            <input type="text" name="reference_no" value="{{ old('reference_no', $voucher?->reference_no) }}" placeholder="Reference number">
        </div>
        <div class="field">
            <label>Memo</label>
            <input type="text" name="memo" value="{{ old('memo', $voucher?->memo) }}" placeholder="Voucher memo">
        </div>

        <div class="field" style="display:flex;align-items:center;gap:8px;">
            <input type="checkbox" name="is_pdc" id="is-pdc" value="1" @checked(old('is_pdc', $voucher?->is_pdc))>
            <label for="is-pdc" style="margin:0;">Check in PDC</label>
        </div>
        <div class="field">
            <label>Cheque Date</label>
            <input type="date" name="cheque_date" id="cheque-date" value="{{ old('cheque_date', optional($voucher?->cheque_date)->format('Y-m-d')) }}">
        </div>
    </div>
</div>

<div class="card animate-in" style="margin-top:14px;">
    <div class="table-wrap">
        <table class="erp-table" id="voucher-items-table">
            <thead>
                <tr>
                    <th>Account Name</th>
                    <th>Sub A/C</th>
                    <th>Job/Project</th>
                    <th>Cost Center</th>
                    <th>Memo</th>
                    <th style="text-align:right;">Amount</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="voucher-items-body"></tbody>
        </table>
    </div>
    <div style="padding:12px;border-top:1px solid var(--border);display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap;">
        <button type="button" class="btn btn-ghost btn-sm" id="add-line">+ Add Line</button>
        <div style="display:grid;grid-template-columns:repeat(3,minmax(120px,1fr));gap:10px;min-width:min(460px,100%);" class="voucher-footer-grid">
            <div class="field" style="margin-bottom:0;">
                <label>Total Amount</label>
                <input type="text" id="total-amount" value="0.00" readonly>
            </div>
            <div class="field" style="margin-bottom:0;">
                <label>Tax</label>
                <input type="number" step="0.01" min="0" name="tax_amount" id="tax-amount" value="{{ old('tax_amount', $voucher?->tax_amount ?? 0) }}">
            </div>
            <div class="field" style="margin-bottom:0;">
                <label>Net Amount</label>
                <input type="text" id="net-amount" value="0.00" readonly>
            </div>
        </div>
    </div>
</div>

</form>
@endsection

@push('styles')
<style>
.hidden { display: none; }
@media (max-width: 900px) {
    .voucher-header-grid { grid-template-columns: 1fr !important; }
    .voucher-footer-grid { grid-template-columns: 1fr !important; min-width: 100% !important; }
}
#voucher-items-table td input, #voucher-items-table td select {
    min-height: 36px;
    font-size: 12px;
}
</style>
@endpush

@php
    $initialItemsForJs = old('items');
    if ($initialItemsForJs === null) {
        $initialItemsForJs = $voucher?->items
            ? $voucher->items->map(function ($item) {
                return [
                    'account_id' => $item->account_id,
                    'sub_account_id' => $item->sub_account_id,
                    'job_project' => $item->job_project,
                    'cost_center' => $item->cost_center,
                    'memo' => $item->memo,
                    'amount' => (float) $item->amount,
                ];
            })->values()->all()
            : [];
    }
@endphp

@push('scripts')
<script>
(function () {
    const accounts = @json($accounts->map(fn($a) => ['id' => $a->id, 'label' => '['.$a->code.'] '.$a->name])->values());
    const initialItems = @json($initialItemsForJs);
    const tbody = document.getElementById('voucher-items-body');
    const totalInput = document.getElementById('total-amount');
    const taxInput = document.getElementById('tax-amount');
    const netInput = document.getElementById('net-amount');

    function accountOptions() {
        return '<option value="">Select</option>' + accounts.map(a => `<option value="${a.id}">${a.label}</option>`).join('');
    }

    function addRow(data = null) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><select name="items[][account_id]" required>${accountOptions()}</select></td>
            <td><select name="items[][sub_account_id]">${accountOptions()}</select></td>
            <td><input type="text" name="items[][job_project]" placeholder="Job/Project"></td>
            <td><input type="text" name="items[][cost_center]" placeholder="Cost center"></td>
            <td><input type="text" name="items[][memo]" placeholder="Memo"></td>
            <td><input type="number" step="0.01" min="0.01" name="items[][amount]" class="line-amount" value="0"></td>
            <td><button type="button" class="btn btn-red btn-sm remove-line">×</button></td>
        `;
        if (data) {
            tr.querySelector('select[name="items[][account_id]"]').value = data.account_id || '';
            tr.querySelector('select[name="items[][sub_account_id]"]').value = data.sub_account_id || '';
            tr.querySelector('input[name="items[][job_project]"]').value = data.job_project || '';
            tr.querySelector('input[name="items[][cost_center]"]').value = data.cost_center || '';
            tr.querySelector('input[name="items[][memo]"]').value = data.memo || '';
            tr.querySelector('input[name="items[][amount]"]').value = data.amount || 0;
        }
        tbody.appendChild(tr);
    }

    function recalc() {
        const total = [...document.querySelectorAll('.line-amount')].reduce((sum, el) => sum + (parseFloat(el.value) || 0), 0);
        const tax = parseFloat(taxInput.value) || 0;
        totalInput.value = total.toFixed(2);
        netInput.value = (total + tax).toFixed(2);
    }

    function normalizeNames() {
        [...tbody.querySelectorAll('tr')].forEach((row, idx) => {
            row.querySelectorAll('input,select').forEach((input) => {
                const current = input.getAttribute('name');
                if (!current) return;
                input.setAttribute('name', current.replace('items[]', `items[${idx}]`));
            });
        });
    }

    document.getElementById('add-line').addEventListener('click', addRow);
    tbody.addEventListener('input', (e) => {
        if (e.target.classList.contains('line-amount')) recalc();
    });
    tbody.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-line')) {
            e.target.closest('tr').remove();
            recalc();
        }
    });
    taxInput.addEventListener('input', recalc);
    document.getElementById('voucher-form').addEventListener('submit', function (e) {
        normalizeNames();
        if (!tbody.querySelector('tr')) {
            e.preventDefault();
            alert('Please add at least one voucher line.');
        }
    });
    document.getElementById('save-draft-btn').addEventListener('click', function () {
        document.getElementById('save-mode').value = 'draft';
        document.getElementById('voucher-form').submit();
    });
    document.querySelector('button[type="submit"]').addEventListener('click', function () {
        document.getElementById('save-mode').value = 'posted';
    });

    const payToType = document.getElementById('pay-to-type');
    const supplierWrap = document.getElementById('pay-to-supplier-wrap');
    const accountWrap = document.getElementById('pay-to-account-wrap');
    const nameWrap = document.getElementById('pay-to-name-wrap');
    const chequeDate = document.getElementById('cheque-date');
    const isPdc = document.getElementById('is-pdc');

    function togglePayTo() {
        supplierWrap.classList.add('hidden');
        accountWrap.classList.add('hidden');
        nameWrap.classList.add('hidden');
        if (payToType.value === 'supplier') supplierWrap.classList.remove('hidden');
        if (payToType.value === 'account') accountWrap.classList.remove('hidden');
        if (payToType.value === 'other') nameWrap.classList.remove('hidden');
    }

    function toggleChequeDate() {
        chequeDate.disabled = !isPdc.checked;
        if (!isPdc.checked) chequeDate.value = '';
    }

    payToType.addEventListener('change', togglePayTo);
    isPdc.addEventListener('change', toggleChequeDate);

    if (initialItems.length) {
        initialItems.forEach(item => addRow(item));
    } else {
        addRow();
    }
    recalc();
    togglePayTo();
    toggleChequeDate();
})();
</script>
@endpush
