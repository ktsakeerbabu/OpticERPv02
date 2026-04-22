@extends('layouts.app')
@section('title', 'Stock Transfer Details')

@section('content')
<div class="page-header animate-in">
    <div>
        <div class="page-title">Transfer: {{ $transfer->transfer_no }}</div>
        <div class="page-sub">Created by {{ $transfer->creator->name }} on {{ $transfer->date->format('d M Y') }}</div>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('inventory.transfers.print', $transfer) }}" target="_blank" class="btn btn-ghost btn-sm">🖨 Print</a>
        <form method="POST" action="{{ route('inventory.transfers.out.barcode-print') }}" target="_blank" style="display:inline;">
            @csrf
            @foreach($transfer->items as $i => $item)
                <input type="hidden" name="items[{{ $i }}][product_id]" value="{{ $item->product_id }}">
                <input type="hidden" name="items[{{ $i }}][quantity]" value="{{ $item->quantity }}">
            @endforeach
            <button type="submit" class="btn btn-ghost btn-sm">🏷️ Barcode Print</button>
        </form>
        <a href="{{ route('inventory.transfers.index') }}" class="btn btn-ghost btn-sm">← Back to List</a>
        @if($transfer->status == 'sent' && auth()->user()->branch_id == $transfer->to_location_id)
        <form action="{{ route('inventory.transfers.receive', $transfer) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-teal btn-sm" onclick="return confirm('Confirm receipt of these items?')">Receive IN</button>
        </form>
        @endif
    </div>
</div>

<div style="display:grid;grid-template-columns:300px 1fr;gap:20px;" class="animate-in">
    <div class="card card-pad">
        <div class="section-title">Transfer Summary</div>
        <div style="display:flex;flex-direction:column;gap:16px;">
            <div>
                <label style="font-size:11px;font-weight:600;color:var(--text-3);text-transform:uppercase;">From Location</label>
                <div style="font-weight:600;">{{ $transfer->fromLocation->name }}</div>
            </div>
            <div>
                <label style="font-size:11px;font-weight:600;color:var(--text-3);text-transform:uppercase;">To Location</label>
                <div style="font-weight:600;">{{ $transfer->toLocation->name }}</div>
            </div>
            <div>
                <label style="font-size:11px;font-weight:600;color:var(--text-3);text-transform:uppercase;">Current Status</label>
                <div>
                    @if($transfer->status == 'pending')
                        <span class="badge badge-orange">Pending</span>
                    @elseif($transfer->status == 'sent')
                        <span class="badge badge-blue">Sent</span>
                    @else
                        <span class="badge badge-green">Received</span>
                    @endif
                </div>
            </div>
            @if($transfer->notes)
            <div>
                <label style="font-size:11px;font-weight:600;color:var(--text-3);text-transform:uppercase;">Notes</label>
                <div style="font-size:13px;color:var(--text-2);line-height:1.5;">{{ $transfer->notes }}</div>
            </div>
            @endif
        </div>
    </div>

    <div class="card card-pad">
        <div class="section-title">Items in Transfer</div>
        <div class="table-wrap">
            <table class="erp-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th style="width:120px;text-align:right;">Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transfer->items as $item)
                    <tr>
                        <td>
                            <div style="font-weight:600;">{{ $item->product->name }}</div>
                            <div style="font-size:11px;color:var(--text-3);">{{ $item->product->sku }}</div>
                        </td>
                        <td style="text-align:right;font-weight:700;">{{ $item->quantity }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
