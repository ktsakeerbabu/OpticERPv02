@extends('layouts.app')
@section('title', 'Payment Vouchers')

@section('content')
<div class="page-header animate-in">
    <div>
        <div class="page-title">Payment Vouchers</div>
        <div class="page-sub">Cash/Bank payment records with accounting detail lines</div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('payment-vouchers.report') }}" class="btn btn-ghost">Report</a>
        <a href="{{ route('payment-vouchers.create') }}" class="btn btn-primary">+ New Voucher</a>
    </div>
</div>

<div class="card animate-in">
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Doc No</th>
                    <th>Date</th>
                    <th>Pay To</th>
                    <th>Cash/Bank A/C</th>
                    <th>Branch</th>
                    <th>Status</th>
                    <th style="text-align:right;">Net Amount</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($vouchers as $voucher)
                    <tr>
                        <td>{{ $voucher->doc_no }}</td>
                        <td>{{ $voucher->voucher_date->format('d M Y') }}</td>
                        <td>
                            @if($voucher->pay_to_type === 'supplier')
                                {{ $voucher->supplier?->name ?? 'Supplier' }}
                            @elseif($voucher->pay_to_type === 'account')
                                {{ $voucher->payToAccount?->name ?? 'Account' }}
                            @else
                                {{ $voucher->pay_to_name }}
                            @endif
                        </td>
                        <td>{{ $voucher->cashBankAccount?->name }}</td>
                        <td>{{ $voucher->branch?->name }}</td>
                        <td>
                            <span class="badge {{ $voucher->status === 'posted' ? 'badge-green' : 'badge-orange' }}">
                                {{ strtoupper($voucher->status) }}
                            </span>
                        </td>
                        <td style="text-align:right;font-weight:700;">{{ number_format($voucher->net_amount, 2) }}</td>
                        <td>
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="{{ route('payment-vouchers.show', $voucher) }}" class="btn btn-ghost btn-sm">View</a>
                                <a href="{{ route('payment-vouchers.print', $voucher) }}" class="btn btn-ghost btn-sm">Print</a>
                                @if($voucher->status === 'draft')
                                    <a href="{{ route('payment-vouchers.edit', $voucher) }}" class="btn btn-ghost btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('payment-vouchers.destroy', $voucher) }}" onsubmit="return confirm('Delete this draft voucher?')" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-red btn-sm">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:32px;color:var(--text-3);">
                            No payment vouchers found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($vouchers->hasPages())
        <div style="padding:16px;border-top:1px solid var(--border);">
            {{ $vouchers->links() }}
        </div>
    @endif
</div>
@endsection
