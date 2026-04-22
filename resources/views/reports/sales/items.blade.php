@extends('layouts.app')
@section('title', 'Sales Report By Item')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Sales Report By Item</h1>
        <p class="page-sub">Breakdown of sales per product item and category</p>
    </div>
</div>

<x-report-filter-panel :branches="$branches">
    <div class="field">
        <label>Item Type</label>
        <select name="type">
            <option value="">All Types</option>
            @foreach($types as $type)
                <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $type)) }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label>Doctor / Prescribed By</label>
        <select name="prescribed_by" class="select2">
            <option value="">All Doctors</option>
            @foreach($doctors as $doc)
                <option value="{{ $doc }}" {{ request('prescribed_by') == $doc ? 'selected' : '' }}>{{ $doc }}</option>
            @endforeach
        </select>
    </div>
</x-report-filter-panel>

<div class="card animate-in">
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>SKU</th>
                    <th>Type</th>
                    <th style="text-align:right;">Quantity</th>
                    <th style="text-align:right;">Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td><span class="badge badge-gray">{{ $item->sku }}</span></td>
                    <td>{{ ucwords(str_replace('_', ' ', $item->type)) }}</td>
                    <td style="text-align:right; font-weight:600;">{{ $item->total_qty }}</td>
                    <td style="text-align:right; color:var(--c-primary-d); font-weight:700;">QR {{ number_format($item->total_amount, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;">No items found.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background:var(--bg); font-weight:700;">
                    <td colspan="3">TOTALS</td>
                    <td style="text-align:right;">{{ $items->sum('total_qty') }}</td>
                    <td style="text-align:right; color:var(--c-primary-d);">QR {{ number_format($items->sum('total_amount'), 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
