@extends('layouts.app')
@section('title','Lab Jobs')

@section('content')
<div class="page-header">
  <div><div class="page-title">🔬 Lab Jobs</div><div class="page-sub">Lens processing &amp; job tracking</div></div>
  <div style="display:flex;gap:8px;">
    <a href="{{ route('lab-jobs.assignments') }}" class="btn btn-ghost btn-sm">Assignments</a>
    <a href="{{ route('lab-jobs.status') }}" class="btn btn-ghost btn-sm">Status Board</a>
    <a href="{{ route('lab-jobs.create') }}" class="btn btn-primary">+ New Lab Job</a>
  </div>
</div>

{{-- Status summary --}}
<div style="display:grid;grid-template-columns:repeat(7,1fr);gap:8px;margin-bottom:16px;" class="lab-status-grid">
  @foreach([
    ['received','Received','badge-gray'],
    ['in_lab','In Lab','badge-blue'],
    ['lens_cutting','Cutting','badge-orange'],
    ['assembly','Assembly','badge-orange'],
    ['quality_check','QC','badge-blue'],
    ['ready','Ready','badge-green'],
    ['delivered','Delivered','badge-teal'],
  ] as [$status,$label,$badge])
  @php $cnt = \App\Models\LabJob::where('status',$status)->count(); @endphp
  <div class="card card-pad" style="text-align:center;padding:12px;">
    <div style="font-family:var(--font-display);font-size:22px;font-weight:700;">{{ $cnt }}</div>
    <div class="badge {{ $badge }}" style="margin-top:4px;font-size:10px;">{{ $label }}</div>
  </div>
  @endforeach
</div>

<div class="card">
  <form method="post" action="{{ route('lab-jobs.bulk-update') }}" style="padding:12px 12px 0 12px;display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
    @csrf
    <label style="display:flex;align-items:center;gap:6px;margin:0;">
      <input type="checkbox" id="check-all-jobs"> Select all
    </label>
    <select name="status" class="select2" style="min-width:180px;" required>
      <option value="">Bulk status...</option>
      @foreach(['received'=>'Received','in_lab'=>'In Lab','lens_cutting'=>'Lens Cutting','assembly'=>'Assembly','quality_check'=>'Quality Check','ready'=>'Ready','delivered'=>'Delivered'] as $sv=>$sl)
        <option value="{{ $sv }}">{{ $sl }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Update Selected</button>
    <div style="font-size:11px;color:var(--text-3);">Selected jobs on this page only.</div>

  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead>
        <tr><th><input type="checkbox" id="check-all-head"></th><th>Job #</th><th>Branch</th><th>Customer</th><th>Technician</th><th>Status</th><th>Received</th><th>Due</th><th>Frame</th><th>Lens</th></tr>
      </thead>
      <tbody>
        @foreach($jobs as $j)
        <tr>
          <td><input type="checkbox" class="job-check" name="job_ids[]" value="{{ $j->id }}"></td>
          <td style="font-weight:700;color:var(--c-primary-d);">{{ $j->job_no }}</td>
          <td>{{ $j->branch?->name ?? '—' }}</td>
          <td>{{ $j->customer?->name ?? 'Walk-in' }}</td>
          <td>{{ $j->technician?->name ?? '—' }}</td>
          <td>
            @php $sc=match($j->status){
              'received'=>'badge-gray','in_lab'=>'badge-blue','lens_cutting','assembly'=>'badge-orange',
              'quality_check'=>'badge-blue','ready'=>'badge-green','delivered'=>'badge-teal',default=>'badge-gray'}; @endphp
            <div style="display:flex;gap:6px;align-items:center;">
              <span class="badge {{ $sc }}">{{ ucwords(str_replace('_',' ',$j->status)) }}</span>
              <form method="post" action="{{ route('lab-jobs.update',$j) }}">
                @csrf
                @method('PUT')
                <select name="status" class="select2" onchange="this.form.submit()" style="min-width:130px;">
                  @foreach(['received'=>'Received','in_lab'=>'In Lab','lens_cutting'=>'Lens Cutting','assembly'=>'Assembly','quality_check'=>'Quality Check','ready'=>'Ready','delivered'=>'Delivered'] as $sv=>$sl)
                    <option value="{{ $sv }}" @selected($j->status===$sv)>{{ $sl }}</option>
                  @endforeach
                </select>
              </form>
            </div>
          </td>
          <td>{{ $j->received_date?->format('d M Y') ?? '—' }}</td>
          <td style="{{ $j->due_date && $j->due_date->isPast() && $j->status!='delivered' ? 'color:var(--c-red);font-weight:700;' : '' }}">
            {{ $j->due_date?->format('d M Y') ?? '—' }}
          </td>
          <td>{{ $j->frame_type ?? '—' }}</td>
          <td>{{ $j->lens_type ?? '—' }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  </form>
  <div style="padding:16px;">{{ $jobs->links() }}</div>
</div>
@push('styles')
<style>@media(max-width:860px){.lab-status-grid{grid-template-columns:repeat(4,1fr)!important;}}@media(max-width:480px){.lab-status-grid{grid-template-columns:repeat(2,1fr)!important;}}</style>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const allA = document.getElementById('check-all-jobs');
  const allB = document.getElementById('check-all-head');
  const checks = () => Array.from(document.querySelectorAll('.job-check'));
  function setAll(v){ checks().forEach(c => c.checked = v); }
  if (allA) allA.addEventListener('change', () => { setAll(allA.checked); if(allB) allB.checked = allA.checked; });
  if (allB) allB.addEventListener('change', () => { setAll(allB.checked); if(allA) allA.checked = allB.checked; });
});
</script>
@endpush
@endsection
