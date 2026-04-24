@extends('layouts.app')
@section('title','Prescriptions')

@section('content')
<div class="page-header">
  <div><div class="page-title">📋 Prescriptions</div><div class="page-sub">Patient eye prescriptions &amp; Rx history</div></div>
  <a href="{{ route('prescriptions.create') }}" class="btn btn-primary">+ New Prescription</a>
</div>
<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead>
        <tr><th>Date</th><th>Customer</th><th>Doctor</th><th>OD (Right)</th><th>OS (Left)</th><th>PD</th><th>Recommendation</th><th class="text-right">Action</th></tr>
      </thead>
      <tbody>
        @foreach($prescriptions as $rx)
        <tr>
          <td>{{ $rx->prescribed_at?->format('d M Y') }}</td>
          <td style="font-weight:600;">{{ $rx->customer?->name ?? '—' }}</td>
          <td>{{ $rx->doctor_name ?? '—' }}</td>
          <td style="font-family:monospace;font-size:12px;">
            {{ collect([$rx->od_sphere,$rx->od_cylinder,$rx->od_axis])->filter()->join(' / ') ?: '—' }}
          </td>
          <td style="font-family:monospace;font-size:12px;">
            {{ collect([$rx->os_sphere,$rx->os_cylinder,$rx->os_axis])->filter()->join(' / ') ?: '—' }}
          </td>
          <td>{{ $rx->pd ?? '—' }}</td>
          <td>{{ $rx->lens_recommendation ?? '—' }}</td>
          <td class="text-right">
            <a href="{{ route('prescriptions.print', $rx) }}" target="_blank" class="btn btn-ghost btn-xs">🖨 Print</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="padding:16px;">{{ $prescriptions->links() }}</div>
</div>
@endsection
