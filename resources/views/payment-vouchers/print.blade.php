@extends('layouts.app')
@section('title', 'Print Payment Voucher')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Print Payment Voucher</div>
        <div class="page-sub">{{ $paymentVoucher->doc_no }} · {{ $paymentVoucher->voucher_date->format('d M Y') }}</div>
    </div>
    <button onclick="window.print()" class="btn btn-primary">Print</button>
</div>

<div class="card card-pad">
    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:12px;">
        <div><strong>Doc No:</strong> {{ $paymentVoucher->doc_no }}</div>
        <div><strong>Date:</strong> {{ $paymentVoucher->voucher_date->format('d M Y') }}</div>
        <div><strong>Status:</strong> {{ strtoupper($paymentVoucher->status) }}</div>
        <div><strong>Branch:</strong> {{ $paymentVoucher->branch?->name }}</div>
        <div><strong>Cash/Bank A/C:</strong> {{ $paymentVoucher->cashBankAccount?->name }}</div>
        <div><strong>Reference:</strong> {{ $paymentVoucher->reference_no ?: '-' }}</div>
    </div>

    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Account</th>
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
                    <td style="text-align:right;">{{ number_format($item->amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" style="text-align:right;">Total</th>
                    <th style="text-align:right;">{{ number_format($paymentVoucher->total_amount, 2) }}</th>
                </tr>
                <tr>
                    <th colspan="5" style="text-align:right;">Tax</th>
                    <th style="text-align:right;">{{ number_format($paymentVoucher->tax_amount, 2) }}</th>
                </tr>
                <tr>
                    <th colspan="5" style="text-align:right;">Net</th>
                    <th style="text-align:right;">{{ number_format($paymentVoucher->net_amount, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
