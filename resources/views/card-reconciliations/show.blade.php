@extends('layouts.app')
@section('title','Card Reconciliation Details')

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">Settlement {{ $rec->doc_no }}</div>
    <div class="page-sub">{{ $rec->date?->format('d M Y') }} · {{ $rec->location?->name }}</div>
  </div>
  <div style="display:flex;gap:8px;">
    @if($rec->status !== 'cancelled')
      <form method="post" action="{{ route('card-reconciliations.destroy', $rec) }}" onsubmit="return confirm('Cancel this reconciliation? Transactions will be reopened.')">
        @csrf @method('DELETE')
        <button class="btn btn-red">Cancel</button>
      </form>
    @endif
    <button onclick="window.print()" class="btn btn-ghost">Print</button>
    <a href="{{ route('card-reconciliations.index') }}" class="btn btn-ghost">Back</a>
  </div>
</div>

<div class="card card-pad" style="margin-bottom:12px;">
  <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;">
    <div><strong>Bank:</strong> {{ $rec->bank?->name }}</div>
    <div><strong>Commission A/C:</strong> {{ $rec->commissionAccount?->name ?? '-' }}</div>
    <div><strong>Status:</strong> {{ strtoupper($rec->status) }}</div>
    <div><strong>Card Type:</strong> {{ $rec->card_type ?? 'ALL' }}</div>
    <div><strong>Total:</strong> {{ number_format($rec->total_amount,2) }}</div>
    <div><strong>Commission:</strong> {{ number_format($rec->commission_amount,2) }}</div>
    <div><strong>Adjustment:</strong> {{ number_format($rec->adjustment,2) }}</div>
    <div><strong>Net:</strong> {{ number_format($rec->net_amount,2) }}</div>
  </div>
  @if($rec->memo)<div style="margin-top:8px;"><strong>Memo:</strong> {{ $rec->memo }}</div>@endif
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table">
      <thead><tr><th>Date</th><th>Invoice</th><th>Party</th><th>Card</th><th>Card No</th><th style="text-align:right;">Amount</th></tr></thead>
      <tbody>
      @foreach($rec->items as $item)
        <tr>
          <td>{{ $item->transaction?->date?->format('d M Y') }}</td>
          <td>{{ $item->transaction?->invoice_no }}</td>
          <td>{{ $item->transaction?->customer_name }}</td>
          <td>{{ $item->transaction?->card_type }}</td>
          <td>{{ $item->transaction?->card_last4 ? '****'.$item->transaction->card_last4 : '-' }}</td>
          <td style="text-align:right;font-weight:700;">{{ number_format($item->amount,2) }}</td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
