<div style="padding:14px;">
  <div style="font-weight:700;font-size:14px;margin-bottom:12px;color:var(--text-1);">Prescription History (Rx)</div>
  @if($prescriptions->count() > 0)
  <div style="border:1.5px solid var(--border);border-radius:var(--radius-md);overflow:hidden;">
    <table style="width:100%;border-collapse:collapse;font-size:12px;">
      <thead style="background:var(--bg);">
        <tr>
          <th style="padding:8px 10px;text-align:left;border-bottom:1px solid var(--border);">Date</th>
          <th style="padding:8px 10px;text-align:center;border-bottom:1px solid var(--border);">OD (R)</th>
          <th style="padding:8px 10px;text-align:center;border-bottom:1px solid var(--border);">OS (L)</th>
          <th style="padding:8px 10px;text-align:center;border-bottom:1px solid var(--border);">PD</th>
          <th style="padding:8px 10px;text-align:center;border-bottom:1px solid var(--border);">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($prescriptions as $rx)
        <tr style="border-bottom:1px solid var(--border);">
          <td style="padding:8px 10px;font-weight:600;">{{ $rx->prescribed_at?->format('d/m/Y') }}</td>
          <td style="padding:8px 10px;text-align:center;font-family:monospace;">{{ collect([$rx->od_sphere,$rx->od_cylinder,$rx->od_axis])->filter()->join(' / ') ?: '—' }}</td>
          <td style="padding:8px 10px;text-align:center;font-family:monospace;">{{ collect([$rx->os_sphere,$rx->os_cylinder,$rx->os_axis])->filter()->join(' / ') ?: '—' }}</td>
          <td style="padding:8px 10px;text-align:center;">{{ $rx->pd ?: '—' }}</td>
          <td style="padding:8px 10px;text-align:center;">
            <button type="button" class="btn btn-primary btn-xs" onclick="useRx({{ json_encode($rx) }})" style="padding:4px 8px;font-size:11px;">✓ Use Rx</button>
            <a href="{{ route('prescriptions.print', $rx) }}" target="_blank" class="btn btn-ghost btn-xs">🖨 Print</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @else
  <div style="padding:20px;text-align:center;color:var(--text-3);border:1.5px dashed var(--border);border-radius:var(--radius-md);">
    No prescription records found.
  </div>
  @endif
</div>