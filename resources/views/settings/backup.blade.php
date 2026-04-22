@extends('layouts.app')
@section('title', 'Database Backup')

@section('content')
<div class="page-header">
  <div><div class="page-title">⚙️ Database Backup</div></div>
</div>

<div style="display:grid;grid-template-columns:200px 1fr;gap:16px;">
  <div class="card card-pad" style="height:fit-content;">
    @foreach([
      ['Company','settings.company','🏢'],
      ['Currency','settings.currency','💱'],
      ['Tax','settings.tax','📊'],
      ['Invoices','settings.invoices','🧾'],
      ['Backup','settings.backup','💾'],
      ['Logs','settings.logs','📋'],
    ] as [$label,$route,$icon])
    <a href="{{ route($route) }}" style="display:flex;align-items:center;gap:8px;padding:9px 10px;border-radius:var(--radius-md);font-size:13px;font-weight:500;color:{{ request()->routeIs($route) ? 'var(--c-primary-d)' : 'var(--text-2)' }};background:{{ request()->routeIs($route) ? 'var(--c-primary-l)' : 'transparent' }};margin-bottom:2px;transition:var(--transition-s);">
      <span>{{ $icon }}</span>{{ $label }}
    </a>
    @endforeach
  </div>

  <div class="card card-pad">
    <div class="section-title">Manual Backup</div>
    <p style="color:var(--text-3);font-size:13px;margin-bottom:20px;">
      Generate a snapshot of your database. Backups are stored in the <code>storage/app/backups</code> folder.
    </p>

    <div style="background:var(--bg);padding:20px;border-radius:var(--radius-lg);border:1px dashed var(--border);text-align:center;">
      <div style="font-size:32px;margin-bottom:12px;">💾</div>
      <h4 style="margin-bottom:8px;">Generate New Backup</h4>
      <p style="font-size:12px;color:var(--text-3);margin-bottom:20px;">This will create a .sql file containing all your data.</p>
      
      <form action="{{ route('settings.backup.run') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">Run Backup Now</button>
      </form>
    </div>

    <div style="margin-top:32px;">
      <div class="section-title" style="font-size:14px;">Recent Backups</div>
      <div class="table-wrap" style="margin-top:12px;">
        <table class="erp-table">
          <thead>
            <tr>
              <th>File Name</th>
              <th>Date</th>
              <th style="text-align:right;">Action</th>
            </tr>
          </thead>
          <tbody>
            @php
              $backups = glob(storage_path('app/backups/*.sql'));
              array_multisort(array_map('filemtime', $backups), SORT_DESC, $backups);
            @endphp
            @forelse($backups as $file)
              <tr>
                <td style="font-family:monospace;font-size:12px;">{{ basename($file) }}</td>
                <td>{{ date('d M Y, h:i A', filemtime($file)) }}</td>
                <td style="text-align:right;">
                  <span class="badge badge-green">Saved on Server</span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" style="text-align:center;color:var(--text-3);padding:20px;">No backups found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
