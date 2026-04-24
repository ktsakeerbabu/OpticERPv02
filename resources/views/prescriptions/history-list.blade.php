<div class="section-title" style="margin-top:24px;">Previous Prescriptions (History)</div>
@if($history->count() > 0)
<div style="border:1.5px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;">
  <table style="width:100%;border-collapse:collapse;font-size:13px;">
    <thead>
      <tr style="background:var(--bg);">
        <th style="padding:10px;text-align:left;">Date</th>
        <th style="padding:10px;text-align:center;">OD (R)</th>
        <th style="padding:10px;text-align:center;">OS (L)</th>
        <th style="padding:10px;text-align:center;">PD</th>
        <th style="padding:10px;text-align:right;">Action</th>
      </tr>
    </thead>
    <tbody>
      @foreach($history as $rx)
      <tr style="border-top:1px solid var(--border);">
        <td style="padding:10px;">{{ $rx->prescribed_at?->format('d M Y') }}</td>
        <td style="padding:10px;text-align:center;font-family:monospace;">{{ collect([$rx->od_sphere,$rx->od_cylinder,$rx->od_axis])->filter()->join(' / ') ?: '—' }}</td>
        <td style="padding:10px;text-align:center;font-family:monospace;">{{ collect([$rx->os_sphere,$rx->os_cylinder,$rx->os_axis])->filter()->join(' / ') ?: '—' }}</td>
        <td style="padding:10px;text-align:center;">{{ $rx->pd ?: '—' }}</td>
        <td style="padding:10px;text-align:right;">
          <a href="{{ route('prescriptions.print', $rx) }}" target="_blank" class="btn btn-ghost btn-xs" style="padding:4px 8px;font-size:11px;">🖨 Print</a>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@else
<div style="padding:20px;text-align:center;color:var(--text-3);border:1.5px dashed var(--border);border-radius:var(--radius-lg);">
  No previous records found for this customer.
</div>
@endif