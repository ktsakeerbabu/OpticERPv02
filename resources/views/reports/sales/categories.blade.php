@extends('layouts.app')
@section('title', 'Sales Categories Report')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Sales Categories Report</h1>
        <p class="page-sub">Sales performance analysis by product category</p>
    </div>
</div>

<x-report-filter-panel :branches="$branches" />

<div class="card animate-in">
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Category Name</th>
                    <th style="text-align:right;">Total Invoices</th>
                    <th style="text-align:right;">Total Quantity</th>
                    <th style="text-align:right;">Total Sales Amount</th>
                    <th style="text-align:right;">Contribution</th>
                </tr>
            </thead>
            <tbody>
                @php $totalAmount = $categoryReport->sum('total_amount') ?: 1; @endphp
                @forelse($categoryReport as $row)
                <tr>
                    <td><span style="font-weight:600; color:var(--text-1);">📁 {{ $row->name }}</span></td>
                    <td style="text-align:right;"><span class="badge badge-gray">{{ $row->total_invoices }}</span></td>
                    <td style="text-align:right; font-weight:600;">{{ $row->total_qty }}</td>
                    <td style="text-align:right; font-weight:700; color:var(--c-primary-d);">QR {{ number_format($row->total_amount, 2) }}</td>
                    <td style="text-align:right;">
                        <div style="display:flex; align-items:center; gap:10px; justify-content:flex-end;">
                            <div class="progress-bar" style="width:100px;"><div class="progress-fill" style="width:{{ ($row->total_amount / $totalAmount) * 100 }}%;"></div></div>
                            <span>{{ number_format(($row->total_amount / $totalAmount) * 100, 1) }}%</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;">No data found.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background:var(--bg); font-weight:700;">
                    <td>TOTALS</td>
                    <td style="text-align:right;">{{ $categoryReport->sum('total_invoices') }}</td>
                    <td style="text-align:right;">{{ $categoryReport->sum('total_qty') }}</td>
                    <td style="text-align:right; color:var(--c-primary-d);">QR {{ number_format($categoryReport->sum('total_amount'), 2) }}</td>
                    <td style="text-align:right;">100%</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
