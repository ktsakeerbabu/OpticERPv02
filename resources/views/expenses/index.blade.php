@extends('layouts.app')
@section('title', 'Expenses')

@section('content')
<div class="page-header animate-in">
    <div>
        <div class="page-title">Shop Expenses</div>
        <div class="page-sub">Track and manage your business costs</div>
    </div>
    <a href="{{ route('expenses.create') }}" class="btn btn-primary">+ Record Expense</a>
</div>

<div class="card animate-in">
    <div class="card-pad" style="border-bottom:1px solid var(--border);">
        <div class="section-title" style="margin-bottom:0;">Expense History</div>
    </div>
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Account</th>
                    <th>Branch</th>
                    <th>Description</th>
                    <th style="text-align:right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $e)
                <tr>
                    <td>{{ $e->expense_date->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;flex-direction:column;">
                            <span style="font-weight:600;">{{ $e->account->name }}</span>
                            <span style="font-size:10px;color:var(--text-3);">{{ $e->account->code }}</span>
                        </div>
                    </td>
                    <td>{{ $e->branch->name }}</td>
                    <td>{{ $e->description ?? '—' }}</td>
                    <td style="text-align:right;font-weight:700;color:var(--c-red);">QR {{ number_format($e->amount, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:32px;color:var(--text-3);">No expenses recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($expenses->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border);">
        {{ $expenses->links() }}
    </div>
    @endif
</div>
@endsection
