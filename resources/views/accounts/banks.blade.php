@extends('layouts.app')
@section('title','Bank Accounts')
@section('content')
<div class="page-header">
  <div>
    <div class="page-title">🏦 Bank & Cash Accounts</div>
    <div class="page-sub">Manage your financial liquidity</div>
  </div>
  <div class="page-actions">
    <a href="{{ route('accounts.create', ['type' => 'asset', 'subtype' => 'Current Asset']) }}" class="btn btn-primary btn-sm">+ Add New Bank</a>
  </div>
</div>

<div class="kpi-grid">
  @php
    $totalBankBalance = 0; // Placeholder for future balance calculation
  @endphp
  <div class="kpi-card" style="--kpi-color: var(--c-primary);">
    <div class="kpi-header">
      <div class="kpi-label">Total Liquidity</div>
      <div class="kpi-icon">💰</div>
    </div>
    <div class="kpi-value">QR {{ number_format($totalBankBalance, 2) }}</div>
    <div class="kpi-sub">Combined Bank & Cash</div>
  </div>
  
  <div class="kpi-card" style="--kpi-color: var(--c-teal);">
    <div class="kpi-header">
      <div class="kpi-label">Active Accounts</div>
      <div class="kpi-icon">🏦</div>
    </div>
    <div class="kpi-value">{{ $bankAccounts->where('is_active', true)->count() }}</div>
    <div class="kpi-sub">Across all branches</div>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table datatable">
      <thead>
        <tr>
          <th>Account Code</th>
          <th>Account Name</th>
          <th>Currency</th>
          <th>Status</th>
          <th style="text-align:right;">Current Balance</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($bankAccounts as $account)
        <tr>
          <td><span class="badge badge-gray">{{ $account->code }}</span></td>
          <td>
            <div style="font-weight: 600;">{{ $account->name }}</div>
            <div style="font-size: 11px; color: var(--text-3);">{{ $account->subtype ?? 'Bank Account' }}</div>
          </td>
          <td>{{ $account->currency }}</td>
          <td>
            @if($account->is_active)
              <span class="badge badge-green">Active</span>
            @else
              <span class="badge badge-red">Inactive</span>
            @endif
          </td>
          <td style="text-align:right; font-weight: 700; color: var(--c-primary);">
            {{ $account->currency }} 0.00
          </td>
          <td>
            <div style="display:flex;gap:8px;">
              <a href="{{ route('accounts.show', $account) }}" class="btn btn-ghost btn-sm">View</a>
              <a href="{{ route('accounts.edit', $account) }}" class="btn btn-ghost btn-sm">Edit</a>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center; padding:40px; color:var(--text-3);">
            No bank accounts found. Create one in the Chart of Accounts.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="card card-pad" style="margin-top: 20px;">
  <div class="section-title">Quick Reconciliation</div>
  <p style="font-size: 13px; color: var(--text-2); margin-bottom: 16px;">
    Need to reconcile your bank statement? Use our reconciliation tool to match transactions.
  </p>
  <a href="{{ route('accounts.bank-reconciliation') }}" class="btn btn-ghost btn-sm">Start Reconciliation</a>
</div>

@endsection

@push('scripts')
<script>
  $(document).ready(function() {
    $('.datatable').DataTable();
  });
</script>
@endpush