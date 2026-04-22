@extends('layouts.app')
@section('title', 'Sales Register')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Sales Register</h1>
        <p class="page-sub">Detailed list of all confirmed sales and invoices</p>
    </div>
</div>

<x-report-filter-panel :branches="$branches">
    <div class="field">
        <label>Doctor / Prescribed By</label>
        <select name="prescribed_by" class="select2">
            <option value="">All Doctors</option>
            @foreach($doctors as $doc)
                <option value="{{ $doc }}" {{ request('prescribed_by') == $doc ? 'selected' : '' }}>{{ $doc }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label>Insurance Provider</label>
        <input type="text" name="insurance_provider" value="{{ request('insurance_provider') }}" placeholder="Search provider...">
    </div>
</x-report-filter-panel>

<div class="card animate-in">
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Invoice No</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Branch</th>
                    <th>Doctor</th>
                    <th>Payment Method</th>
                    <th>Grand Total</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td><a href="{{ route('sales.orders.show', $sale->id) }}" class="cell-link">{{ $sale->invoice_no }}</a></td>
                    <td>{{ $sale->invoice_date->format('d/m/Y') }}</td>
                    <td>{{ $sale->customer->name }}</td>
                    <td>{{ $sale->branch->name }}</td>
                    <td>{{ $sale->prescribed_by ?? 'N/A' }}</td>
                    <td><span class="badge badge-gray">{{ strtoupper($sale->payment_type) }}</span></td>
                    <td style="font-weight:700;">QR {{ number_format($sale->grand_total, 2) }}</td>
                    <td style="color:var(--c-green);">QR {{ number_format($sale->amount_paid, 2) }}</td>
                    <td style="color:{{ $sale->balance_amount > 0 ? 'var(--c-red)' : 'var(--text-1)' }};">QR {{ number_format($sale->balance_amount, 2) }}</td>
                    <td><span class="badge badge-green">{{ strtoupper($sale->status) }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align:center;">No records found matching the filters.</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background:var(--bg); font-weight:700;">
                    <td colspan="6" style="text-align:right;">TOTALS</td>
                    <td style="color:var(--c-primary-d);">QR {{ number_format($sales->sum('grand_total'), 2) }}</td>
                    <td style="color:var(--c-green);">QR {{ number_format($sales->sum('amount_paid'), 2) }}</td>
                    <td style="color:var(--c-red);">QR {{ number_format($sales->sum('balance_amount'), 2) }}</td>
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
