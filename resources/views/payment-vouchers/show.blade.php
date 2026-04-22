@extends('layouts.app')
@section('title', 'Payment Voucher Details')

@section('content')
<div class="page-header animate-in">
    <div>
        <div class="page-title">Payment Voucher {{ $paymentVoucher->doc_no }}</div>
        <div class="page-sub">Recorded on {{ $paymentVoucher->voucher_date->format('d M Y') }}</div>
    </div>
    <div style="display:flex;gap:8px;">
        @if($paymentVoucher->status === 'draft')
            <a href="{{ route('payment-vouchers.edit', $paymentVoucher) }}" class="btn btn-ghost">Edit Draft</a>
        @endif
        <a href="{{ route('payment-vouchers.print', $paymentVoucher) }}" class="btn btn-ghost">Print</a>
        <a href="{{ route('payment-vouchers.index') }}" class="btn btn-ghost">Back</a>
    </div>
</div>

<div class="card card-pad animate-in" style="margin-bottom:12px;">
    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;" class="voucher-show-grid">
        <div><strong>Pay To:</strong>
            @if($paymentVoucher->pay_to_type === 'supplier')
                {{ $paymentVoucher->supplier?->name }}
            @elseif($paymentVoucher->pay_to_type === 'account')
                {{ $paymentVoucher->payToAccount?->name }}
            @else
                {{ $paymentVoucher->pay_to_name }}
            @endif
        </div>
        <div><strong>Branch:</strong> {{ $paymentVoucher->branch?->name }}</div>
        <div><strong>Cash/Bank A/C:</strong> {{ $paymentVoucher->cashBankAccount?->name }}</div>
        <div><strong>Reference No:</strong> {{ $paymentVoucher->reference_no ?? '-' }}</div>
        <div><strong>Status:</strong> {{ strtoupper($paymentVoucher->status) }}</div>
        <div><strong>PDC:</strong> {{ $paymentVoucher->is_pdc ? 'Yes' : 'No' }}</div>
        <div><strong>Cheque Date:</strong> {{ $paymentVoucher->cheque_date?->format('d M Y') ?? '-' }}</div>
    </div>
    @if($paymentVoucher->memo)
        <div style="margin-top:10px;"><strong>Memo:</strong> {{ $paymentVoucher->memo }}</div>
    @endif
</div>

<div class="card animate-in">
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Account Name</th>
                    <th>Sub A/C</th>
                    <th>Job/Project</th>
                    <th>Cost Center</th>
                    <th>Memo</th>
                    <th style="text-align:right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($paymentVoucher->items as $item)
                    <tr>
                        <td>{{ $item->account?->name }}</td>
                        <td>{{ $item->subAccount?->name ?? '-' }}</td>
                        <td>{{ $item->job_project ?? '-' }}</td>
                        <td>{{ $item->cost_center ?? '-' }}</td>
                        <td>{{ $item->memo ?? '-' }}</td>
                        <td style="text-align:right;font-weight:700;">{{ number_format($item->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding:12px 14px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:18px;flex-wrap:wrap;">
        <div><strong>Total:</strong> {{ number_format($paymentVoucher->total_amount, 2) }}</div>
        <div><strong>Tax:</strong> {{ number_format($paymentVoucher->tax_amount, 2) }}</div>
        <div><strong>Net:</strong> {{ number_format($paymentVoucher->net_amount, 2) }}</div>
    </div>
</div>

@if($paymentVoucher->journals->count())
<div class="card animate-in" style="margin-top:12px;">
    <div class="card-pad" style="border-bottom:1px solid var(--border);">
        <div class="section-title" style="margin-bottom:0;">Journal Entries (Double Entry)</div>
    </div>
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Account</th>
                    <th>Narration</th>
                    <th style="text-align:right;">Debit</th>
                    <th style="text-align:right;">Credit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($paymentVoucher->journals as $j)
                    <tr>
                        <td>{{ $j->account?->name }}</td>
                        <td>{{ $j->narration ?? '-' }}</td>
                        <td style="text-align:right;">{{ number_format($j->debit, 2) }}</td>
                        <td style="text-align:right;">{{ number_format($j->credit, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
@media (max-width: 900px) {
    .voucher-show-grid { grid-template-columns: 1fr !important; }
}
</style>
@endpush
