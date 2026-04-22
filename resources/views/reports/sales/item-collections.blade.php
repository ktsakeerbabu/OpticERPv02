@extends('layouts.app')
@section('title', 'Item Wise Collection Report')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Item Wise Collection Report</h1>
        <p class="page-sub">Sales revenue breakdown by product type (Estimates)</p>
    </div>
</div>

<x-report-filter-panel :branches="$branches" />

<div class="card animate-in">
    <div class="card-pad">
        <div style="max-width: 600px; margin: 0 auto;">
            <table class="erp-table">
                <thead>
                    <tr>
                        <th>Product Type</th>
                        <th style="text-align:right;">Total Sales Amount</th>
                        <th style="text-align:right;">Contribution</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalAmount = $data->sum('amount') ?: 1; @endphp
                    @forelse($data as $row)
                    <tr>
                        <td>{{ ucwords(str_replace('_', ' ', $row->type)) }}</td>
                        <td style="text-align:right; font-weight:700;">QR {{ number_format($row->amount, 2) }}</td>
                        <td style="text-align:right;">
                            <div style="display:flex; align-items:center; gap:10px; justify-content:flex-end;">
                                <div class="progress-bar" style="width:100px;"><div class="progress-fill" style="width:{{ ($row->amount / $totalAmount) * 100 }}%;"></div></div>
                                <span>{{ number_format(($row->amount / $totalAmount) * 100, 1) }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;">No data found.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="background:var(--bg); font-weight:700;">
                        <td>TOTAL SALES REVENUE</td>
                        <td style="text-align:right; color:var(--c-primary-d);">QR {{ number_format($data->sum('amount'), 2) }}</td>
                        <td style="text-align:right;">100%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
