@extends('layouts.app')

@section('title', $data['title'])

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">{{ $data['title'] }}</div>
    <div class="page-sub">Posted accounting journal entries only</div>
  </div>
  <div style="display:flex;gap:6px">
    <a class="btn btn-ghost btn-sm" href="{{ route('financial-reports.export', $report) . '?' . http_build_query(request()->query()) }}">Excel CSV</a>
    <a class="btn btn-ghost btn-sm" target="_blank" href="{{ route('financial-reports.print', $report) . '?' . http_build_query(request()->query()) }}">PDF / Print</a>
  </div>
</div>

<div class="card">
  <form method="GET" class="card-pad" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <div class="field">
      <label>From</label>
      <input type="date" name="from" value="{{ $filters['from'] ?? '' }}">
    </div>
    <div class="field">
      <label>To</label>
      <input type="date" name="to" value="{{ $filters['to'] ?? '' }}">
    </div>
    <div class="field">
      <label>Branch ID</label>
      <input name="branch_id" value="{{ $filters['branch_id'] ?? '' }}">
    </div>
    <div class="field">
      <label>Financial Year ID</label>
      <input name="financial_year_id" value="{{ $filters['financial_year_id'] ?? '' }}">
    </div>

    @if($report === 'account-ledger')
      <div class="field">
        <label>Account ID</label>
        <input name="account_id" value="{{ $filters['account_id'] ?? '' }}" required>
      </div>
    @endif

    @if(in_array($report, ['customer-statement', 'supplier-statement'], true))
      <div class="field">
        <label>Party ID</label>
        <input name="party_id" value="{{ $filters['party_id'] ?? '' }}">
      </div>
    @endif

    <button class="btn btn-primary btn-sm">Apply</button>
    <a class="btn btn-ghost btn-sm" href="{{ route('financial-reports.show', $report) }}">Reset</a>
  </form>

  @if(isset($data['checks']))
    <div class="card-pad" style="display:flex;gap:12px;flex-wrap:wrap">
      @foreach($data['checks'] as $label => $value)
        <span class="badge {{ abs($value) < 0.01 ? 'badge-green' : 'badge-red' }}">
          {{ $label }}: {{ number_format($value, 2) }}
        </span>
      @endforeach
    </div>
  @endif

  <div class="table-wrap">
    <table class="erp-table">
      <thead>
        <tr>
          @foreach($data['columns'] as $column)
            <th>{{ $column }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @forelse($data['rows'] as $row)
          <tr>
            @foreach($row as $cell)
              <td>{{ $cell }}</td>
            @endforeach
          </tr>
        @empty
          <tr>
            <td colspan="{{ count($data['columns']) }}" class="empty-state">No posted accounting data found.</td>
          </tr>
        @endforelse
      </tbody>

      @if(!empty($data['totals']))
        <tfoot>
          <tr>
            @foreach($data['totals'] as $key => $value)
              <th>{{ $key }}: {{ is_numeric($value) ? number_format($value, 2) : $value }}</th>
            @endforeach
          </tr>
        </tfoot>
      @endif
    </table>
  </div>
</div>
@endsection
