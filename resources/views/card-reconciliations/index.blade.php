@extends('layouts.app')
@section('title','Card Reconciliation')

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">Card Reconciliation</div>
    <div class="page-sub">Credit card settlement history</div>
  </div>
  <a href="{{ route('card-reconciliations.create') }}" class="btn btn-primary">+ New Settlement</a>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table">
      <thead>
      <tr>
        <th>Doc No</th><th>Date</th><th>Bank</th><th>Location</th><th>Status</th>
        <th style="text-align:right;">Total</th><th style="text-align:right;">Commission</th><th style="text-align:right;">Net</th><th></th>
      </tr>
      </thead>
      <tbody>
      @forelse($rows as $r)
        <tr>
          <td>{{ $r->doc_no }}</td>
          <td>{{ $r->date?->format('d M Y') }}</td>
          <td>{{ $r->bank?->name }}</td>
          <td>{{ $r->location?->name }}</td>
          <td><span class="badge {{ $r->status === 'cancelled' ? 'badge-red' : 'badge-green' }}">{{ strtoupper($r->status) }}</span></td>
          <td style="text-align:right;">{{ number_format($r->total_amount,2) }}</td>
          <td style="text-align:right;">{{ number_format($r->commission_amount,2) }}</td>
          <td style="text-align:right;font-weight:700;">{{ number_format($r->net_amount,2) }}</td>
          <td><a href="{{ route('card-reconciliations.show', $r) }}" class="btn btn-ghost btn-sm">View</a></td>
        </tr>
      @empty
        <tr><td colspan="9" style="text-align:center;color:var(--text-3);padding:28px;">No reconciliation records.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div style="padding:16px;border-top:1px solid var(--border);">{{ $rows->links() }}</div>
</div>
@endsection
