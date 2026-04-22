@extends('layouts.app')
@section('title', 'Stock Transfers')

@section('content')
<div class="page-header animate-in">
    <div>
        <div class="page-title">Stock Transfers</div>
        <div class="page-sub">Move stock between branches or warehouses</div>
    </div>
    <div class="page-actions">
        <a href="{{ route('inventory.transfers.create_out') }}" class="btn btn-primary">+ New Transfer OUT</a>
    </div>
</div>

<div class="card animate-in">
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Transfer No</th>
                    <th>Date</th>
                    <th>From Location</th>
                    <th>To Location</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transfers as $t)
                <tr>
                    <td><span class="badge badge-gray">{{ $t->transfer_no }}</span></td>
                    <td>{{ $t->date->format('d M Y') }}</td>
                    <td>{{ $t->fromLocation->name }}</td>
                    <td>{{ $t->toLocation->name }}</td>
                    <td>
                        @if($t->status == 'pending')
                            <span class="badge badge-orange">Pending</span>
                        @elseif($t->status == 'sent')
                            <span class="badge badge-blue">Sent</span>
                        @else
                            <span class="badge badge-green">Received</span>
                        @endif
                    </td>
                    <td>{{ $t->creator->name }}</td>
                    <td style="text-align:right;">
                        <div style="display:flex;gap:8px;justify-content:flex-end;">
                            <a href="{{ route('inventory.transfers.show', $t) }}" class="btn btn-ghost btn-sm">View</a>
                            @if($t->status == 'sent' && auth()->user()->canAccessBranch($t->to_location_id))
                            <form action="{{ route('inventory.transfers.receive', $t) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-teal btn-sm" onclick="return confirm('Confirm receipt of these items?')">Receive IN</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--text-3);">No stock transfers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transfers->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border);">
        {{ $transfers->links() }}
    </div>
    @endif
</div>
@endsection
