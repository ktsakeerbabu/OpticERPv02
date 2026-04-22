@extends('layouts.app')
@section('title','Account Details')
@section('content')
<div class="page-header">
  <div>
    <div class="page-title">🔍 Account: {{ $account->name }}</div>
    <div class="page-sub">Detailed information for [{{ $account->code }}]</div>
  </div>
  <div class="page-actions">
    <a href="{{ route('accounts.edit', $account) }}" class="btn btn-primary btn-sm">Edit Account</a>
    <a href="{{ route('accounts.index') }}" class="btn btn-ghost btn-sm">Back to List</a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
  <div class="card card-pad">
    <div class="section-title">Core Information</div>
    <table class="erp-table">
      <tr><td style="width: 140px; font-weight: 600;">Account Code</td><td><span class="badge badge-gray">{{ $account->code }}</span></td></tr>
      <tr><td style="font-weight: 600;">Account Name</td><td>{{ $account->name }}</td></tr>
      <tr><td style="font-weight: 600;">Account Type</td><td>
        <span class="badge {{ match($account->type){'asset'=>'badge-blue','liability'=>'badge-red','equity'=>'badge-purple','revenue'=>'badge-green','expense'=>'badge-orange', default=>'badge-gray'} }}">
          {{ ucfirst($account->type) }}
        </span>
      </td></tr>
      <tr><td style="font-weight: 600;">Subtype</td><td>{{ $account->subtype ?? '-' }}</td></tr>
      <tr><td style="font-weight: 600;">Currency</td><td>{{ $account->currency }}</td></tr>
      <tr><td style="font-weight: 600;">Status</td><td>
        @if($account->is_active)
          <span class="badge badge-green">Active</span>
        @else
          <span class="badge badge-red">Inactive</span>
        @endif
      </td></tr>
      <tr><td style="font-weight: 600;">System Account</td><td>
        @if($account->is_system)
          <span class="badge badge-blue">Yes</span>
        @else
          <span class="badge badge-gray">No</span>
        @endif
      </td></tr>
    </table>
  </div>

  <div class="card card-pad">
    <div class="section-title">Hierarchy & Dimensions</div>
    <table class="erp-table">
      <tr><td style="width: 140px; font-weight: 600;">Parent Account</td><td>{{ $account->parent ? '[' . $account->parent->code . '] ' . $account->parent->name : 'None (Root)' }}</td></tr>
      <tr><td style="font-weight: 600;">Sub-Accounts</td><td>{{ $account->children->count() }}</td></tr>
      <tr><td style="font-weight: 600;">Cost Center</td><td>{{ $account->cost_center ?? '-' }}</td></tr>
      <tr><td style="font-weight: 600;">Profit Center</td><td>{{ $account->profit_center ?? '-' }}</td></tr>
      <tr><td style="font-weight: 600;">Budget Category</td><td>{{ $account->budget_category ?? '-' }}</td></tr>
    </table>

    <div class="divider"></div>
    <div class="section-title">Tags</div>
    <div style="display:flex;flex-wrap:wrap;gap:8px;">
      @forelse($account->tags as $tag)
        <span class="badge badge-teal">{{ $tag->tag_type }}: {{ $tag->value }}</span>
      @empty
        <span style="font-size: 12px; color: var(--text-3);">No tags assigned</span>
      @endforelse
    </div>
  </div>
</div>

<div class="card card-pad" style="margin-top: 20px;">
  <div class="section-title">Audit Trail</div>
  <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:16px;font-size:12px;">
    <div>
      <div style="color: var(--text-3);">Created At</div>
      <div style="font-weight: 500;">{{ $account->created_at->format('d M Y, H:i') }}</div>
      <div style="color: var(--text-3); margin-top: 4px;">Created By</div>
      <div style="font-weight: 500;">{{ $account->creator?->name ?? 'System' }}</div>
    </div>
    <div>
      <div style="color: var(--text-3);">Last Updated At</div>
      <div style="font-weight: 500;">{{ $account->updated_at->format('d M Y, H:i') }}</div>
      <div style="color: var(--text-3); margin-top: 4px;">Updated By</div>
      <div style="font-weight: 500;">{{ $account->updater?->name ?? 'System' }}</div>
    </div>
  </div>
</div>
@endsection