@extends('layouts.app')
@section('title', 'Sales By Salesman')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Sales By Salesman</h1>
        <p class="page-sub">Performance report of sales staff and employees</p>
    </div>
</div>

<x-report-filter-panel :branches="$branches" />

<div class="card animate-in">
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Salesman Name</th>
                    <th style="text-align:right;">Total Invoices</th>
                    <th style="text-align:right;">Total Sales Amount</th>
                    <th style="text-align:right;">Total Received</th>
                    <th style="text-align:right;">Average Order Value</th>
                </tr>
            </thead>
            <tbody>
                @forelse($salesmanReport as $row)
                <tr>
                    <td><span style="font-weight:600; color:var(--text-1);">👤 {{ $row->name }}</span></td>
                    <td style="text-align:right;"><span class="badge badge-gray">{{ $row->total_invoices }}</span></td>
                    <td style="text-align:right; font-weight:700; color:var(--c-primary-d);">QR {{ number_format($row->total_amount, 2) }}</td>
                    <td style="text-align:right; color:var(--c-green);">QR {{ number_format($row->total_received, 2) }}</td>
                    <td style="text-align:right;">QR {{ number_format($row->total_invoices > 0 ? $row->total_amount / $row->total_invoices : 0, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;">No data found.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background:var(--bg); font-weight:700;">
                    <td>TOTALS</td>
                    <td style="text-align:right;">{{ $salesmanReport->sum('total_invoices') }}</td>
                    <td style="text-align:right; color:var(--c-primary-d);">QR {{ number_format($salesmanReport->sum('total_amount'), 2) }}</td>
                    <td style="text-align:right; color:var(--c-green);">QR {{ number_format($salesmanReport->sum('total_received'), 2) }}</td>
                    <td style="text-align:right;">-</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
