@extends('layouts.app')
@section('title', 'Sales Summary Report')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Sales Summary Report</h1>
        <p class="page-sub">Aggregated daily sales totals and collection overview</p>
    </div>
</div>

<x-report-filter-panel :branches="$branches" />

<div class="card animate-in">
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Total Invoices</th>
                    <th>Total Amount</th>
                    <th>Total Received</th>
                    <th>Total Balance</th>
                </tr>
            </thead>
            <tbody>
                @forelse($summary as $row)
                <tr>
                    <td>{{ date('d/m/Y', strtotime($row->date)) }}</td>
                    <td><span class="badge badge-gray">{{ $row->total_invoices }}</span></td>
                    <td style="font-weight:700;">QR {{ number_format($row->total_amount, 2) }}</td>
                    <td style="color:var(--c-green);">QR {{ number_format($row->total_paid, 2) }}</td>
                    <td style="color:{{ $row->total_balance > 0 ? 'var(--c-red)' : 'var(--text-1)' }};">QR {{ number_format($row->total_balance, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;">No data found.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background:var(--bg); font-weight:700;">
                    <td>TOTALS</td>
                    <td>{{ $summary->sum('total_invoices') }}</td>
                    <td style="color:var(--c-primary-d);">QR {{ number_format($summary->sum('total_amount'), 2) }}</td>
                    <td style="color:var(--c-green);">QR {{ number_format($summary->sum('total_paid'), 2) }}</td>
                    <td style="color:var(--c-red);">QR {{ number_format($summary->sum('total_balance'), 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
