@extends('layouts.app')
@section('title', 'Outstanding Invoice Report')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Outstanding Invoice Report</h1>
        <p class="page-sub">List of confirmed invoices with remaining balance</p>
    </div>
</div>

<x-report-filter-panel :branches="$branches" />

<div class="card animate-in">
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Invoice No</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Branch</th>
                    <th style="text-align:right;">Grand Total</th>
                    <th style="text-align:right;">Amount Paid</th>
                    <th style="text-align:right;">Balance Due</th>
                    <th>Payment Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td><a href="{{ route('sales.orders.show', $sale->id) }}" class="cell-link">{{ $sale->invoice_no }}</a></td>
                    <td>{{ $sale->invoice_date->format('d/m/Y') }}</td>
                    <td>{{ $sale->customer->name }}</td>
                    <td>{{ $sale->branch->name }}</td>
                    <td style="text-align:right;">QR {{ number_format($sale->grand_total, 2) }}</td>
                    <td style="text-align:right; color:var(--c-green);">QR {{ number_format($sale->amount_paid, 2) }}</td>
                    <td style="text-align:right; color:var(--c-red); font-weight:700;">QR {{ number_format($sale->balance_amount, 2) }}</td>
                    <td><span class="badge badge-orange">{{ strtoupper($sale->payment_status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;">No outstanding invoices found.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background:var(--bg); font-weight:700;">
                    <td colspan="4">TOTALS</td>
                    <td style="text-align:right;">QR {{ number_format($sales->sum('grand_total'), 2) }}</td>
                    <td style="text-align:right; color:var(--c-green);">QR {{ number_format($sales->sum('amount_paid'), 2) }}</td>
                    <td style="text-align:right; color:var(--c-red);">QR {{ number_format($sales->sum('balance_amount'), 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <div style="padding:15px; border-top:1px solid var(--border);">
        {{ $sales->links() }}
    </div>
</div>
@endsection
