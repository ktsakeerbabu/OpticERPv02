@extends('layouts.app')
@section('title','Chart of Accounts')
@section('content')
<div class="page-header">
  <div>
    <div class="page-title">📊 Chart of Accounts</div>
    <div class="page-sub">Advanced hierarchical structure</div>
  </div>
  <div class="page-actions">
    <a href="{{ route('accounts.index') }}" class="btn btn-ghost btn-sm">List View</a>
    <a href="{{ route('accounts.create') }}" class="btn btn-primary btn-sm">+ New Account</a>
  </div>
</div>

<div class="coa-container">
  <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:20px;" class="coa-grid">
    @foreach($rootAccounts as $root)
    <div class="card coa-card">
      <div class="coa-card-header {{ 'type-'.$root->type }}">
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <div class="coa-type-label">{{ strtoupper($root->type) }}</div>
          <span class="badge badge-gray">{{ $root->code }}</span>
        </div>
        <div class="coa-root-name">{{ $root->name }}</div>
      </div>
      <div class="card-pad coa-tree-body">
        @if($root->descendants->count() > 0)
          <ul class="coa-tree">
            @foreach($root->descendants as $child)
              @include('accounts.partials.tree-item', ['account' => $child])
            @endforeach
          </ul>
        @else
          <div class="empty-state-mini">No sub-accounts</div>
        @endif
      </div>
    </div>
    @endforeach
  </div>
</div>

@push('styles')
<style>
.coa-card { overflow: hidden; display: flex; flex-direction: column; }
.coa-card-header { padding: 15px 20px; border-bottom: 1px solid var(--border); }
.coa-type-label { font-size: 10px; font-weight: 800; letter-spacing: 0.1em; color: var(--text-3); }
.coa-root-name { font-family: var(--font-display); font-size: 16px; font-weight: 700; margin-top: 4px; }

.type-asset { border-top: 4px solid var(--c-primary); }
.type-liability { border-top: 4px solid var(--c-red); }
.type-equity { border-top: 4px solid var(--c-purple); }
.type-revenue { border-top: 4px solid var(--c-green); }
.type-expense { border-top: 4px solid var(--c-orange); }

.coa-tree-body { flex: 1; padding-top: 10px !important; }
.coa-tree { list-style: none; padding-left: 0; }
.coa-tree ul { list-style: none; padding-left: 18px; border-left: 1px dashed var(--border); margin-left: 8px; }
.coa-item { padding: 6px 0; }
.coa-item-content { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.coa-item-info { display: flex; align-items: center; gap: 8px; }
.coa-item-code { font-family: monospace; font-size: 11px; color: var(--text-3); min-width: 40px; }
.coa-item-name { font-size: 13px; font-weight: 500; color: var(--text-2); }
.coa-item-subtype { font-size: 10px; color: var(--text-3); font-style: italic; }

.empty-state-mini { font-size: 12px; color: var(--text-3); text-align: center; padding: 20px 0; }
</style>
@endpush
@endsection
