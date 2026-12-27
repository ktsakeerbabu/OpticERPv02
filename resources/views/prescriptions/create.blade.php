@extends('layouts.app')
@section('title','New Prescription')

@section('content')
<div class="page-header">
  <div><div class="page-title">📋 New Prescription</div></div>
  <a href="{{ route('prescriptions.index') }}" class="btn btn-ghost btn-sm">← Back</a>
</div>

<div style="max-width:780px;">
  <div class="card card-pad">
    <form method="post" action="{{ route('prescriptions.store') }}">
      @csrf
      <div class="section-title">Patient & Doctor</div>
      <div class="input-group">
        <div class="field">
          <label>Customer *</label>
          <select name="customer_id" class="select2" required>
            <option value="">Search customer…</option>
            @foreach($customers as $c)
            <option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->name }} ({{ $c->code }}) {{ $c->phone ? '· '.$c->phone : '' }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label>Prescribed Date *</label>
          <input type="date" name="prescribed_at" value="{{ old('prescribed_at', date('Y-m-d')) }}" required>
        </div>
      </div>
      <div class="input-group">
        <div class="field">
          <label>Optometrist</label>
          <input type="text" name="doctor_name" value="{{ old('doctor_name') }}" placeholder="Enter Optometrist Name manually">
        </div>
        <div class="field">
          <label>PD (Pupillary Distance)</label>
          <input type="text" name="pd" value="{{ old('pd') }}" placeholder="e.g. 62 or 31/31">
        </div>
      </div>
      <div class="field">
        <label>Lens Recommendation</label>
        <select name="lens_recommendation">
          <option value="">Select recommendation</option>
          <option value="Single Vision"         @selected(old('lens_recommendation')=='Single Vision')>Single Vision</option>
          <option value="Progressive"           @selected(old('lens_recommendation')=='Progressive')>Progressive / Bifocal</option>
          <option value="Bifocal"               @selected(old('lens_recommendation')=='Bifocal')>Bifocal</option>
          <option value="Reading Only"          @selected(old('lens_recommendation')=='Reading Only')>Reading Only</option>
          <option value="Contact Lens"          @selected(old('lens_recommendation')=='Contact Lens')>Contact Lens</option>
        </select>
      </div>

      <div class="divider"></div>
      <div class="section-title">Eye Prescription (Rx)</div>

      <div style="display:flex;gap:8px;margin-bottom:12px;">
        <span class="badge badge-blue">OD = Right Eye</span>
        <span class="badge badge-teal">OS = Left Eye</span>
      </div>

      <div style="border:1.5px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;margin-bottom:16px;">
        <table style="width:100%;border-collapse:collapse;">
          <thead>
            <tr style="background:var(--bg);">
              <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);width:90px;">Eye</th>
              <th style="padding:10px 14px;text-align:center;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);">Sphere</th>
              <th style="padding:10px 14px;text-align:center;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);">Cylinder</th>
              <th style="padding:10px 14px;text-align:center;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);">Axis</th>
              <th style="padding:10px 14px;text-align:center;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);">Add</th>
            </tr>
          </thead>
          <tbody>
            <tr style="border-top:1.5px solid var(--border);">
              <td style="padding:8px 14px;font-weight:700;color:var(--c-primary-d);">👁 OD (R)</td>
              <td style="padding:6px 8px;"><input type="text" name="od_sphere"   value="{{ old('od_sphere') }}"   placeholder="+0.00" style="width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px;text-align:center;outline:none;transition:all .15s;" onfocus="this.style.borderColor='var(--c-primary)'" onblur="this.style.borderColor='var(--border)'"></td>
              <td style="padding:6px 8px;"><input type="text" name="od_cylinder" value="{{ old('od_cylinder') }}" placeholder="-0.00" style="width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px;text-align:center;outline:none;transition:all .15s;" onfocus="this.style.borderColor='var(--c-primary)'" onblur="this.style.borderColor='var(--border)'"></td>
              <td style="padding:6px 8px;"><input type="text" name="od_axis"     value="{{ old('od_axis') }}"     placeholder="0°"    style="width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px;text-align:center;outline:none;transition:all .15s;" onfocus="this.style.borderColor='var(--c-primary)'" onblur="this.style.borderColor='var(--border)'"></td>
              <td style="padding:6px 8px;"><input type="text" name="od_add"      value="{{ old('od_add') }}"      placeholder="+0.00" style="width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px;text-align:center;outline:none;transition:all .15s;" onfocus="this.style.borderColor='var(--c-primary)'" onblur="this.style.borderColor='var(--border)'"></td>
            </tr>
            <tr style="border-top:1.5px solid var(--border);">
              <td style="padding:8px 14px;font-weight:700;color:var(--c-teal);">👁 OS (L)</td>
              <td style="padding:6px 8px;"><input type="text" name="os_sphere"   value="{{ old('os_sphere') }}"   placeholder="+0.00" style="width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px;text-align:center;outline:none;transition:all .15s;" onfocus="this.style.borderColor='var(--c-primary)'" onblur="this.style.borderColor='var(--border)'"></td>
              <td style="padding:6px 8px;"><input type="text" name="os_cylinder" value="{{ old('os_cylinder') }}" placeholder="-0.00" style="width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px;text-align:center;outline:none;transition:all .15s;" onfocus="this.style.borderColor='var(--c-primary)'" onblur="this.style.borderColor='var(--border)'"></td>
              <td style="padding:6px 8px;"><input type="text" name="os_axis"     value="{{ old('os_axis') }}"     placeholder="0°"    style="width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px;text-align:center;outline:none;transition:all .15s;" onfocus="this.style.borderColor='var(--c-primary)'" onblur="this.style.borderColor='var(--border)'"></td>
              <td style="padding:6px 8px;"><input type="text" name="os_add"      value="{{ old('os_add') }}"      placeholder="+0.00" style="width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px;text-align:center;outline:none;transition:all .15s;" onfocus="this.style.borderColor='var(--c-primary)'" onblur="this.style.borderColor='var(--border)'"></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="field">
        <label>Remarks</label>
        <textarea name="remarks" rows="2" placeholder="Any special notes for this prescription…">{{ old('remarks') }}</textarea>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
        <a href="{{ route('prescriptions.index') }}" class="btn btn-ghost">Cancel</a>
        <button type="submit" class="btn btn-primary">✓ Save Prescription</button>
      </div>
    </form>
  </div>
  
  <div id="rx-history-container" style="margin-top:24px;"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const customerSelect = document.querySelector('select[name="customer_id"]');
  const historyContainer = document.getElementById('rx-history-container');

  function loadHistory(customerId) {
    if (!customerId) {
      historyContainer.innerHTML = '';
      return;
    }
    
    historyContainer.innerHTML = '<div style="padding:20px;text-align:center;color:var(--text-3);">Loading history...</div>';
    
    fetch(`{{ route('prescriptions.history') }}?customer_id=${customerId}`)
      .then(response => response.text())
      .then(html => {
        historyContainer.innerHTML = html;
      })
      .catch(error => {
        console.error('Error fetching history:', error);
        historyContainer.innerHTML = '<div style="padding:20px;text-align:center;color:var(--c-red);">Failed to load history.</div>';
      });
  }

  if (customerSelect) {
    // For Select2 compatibility
    $(customerSelect).on('change', function() {
      loadHistory(this.value);
    });

    // Initial load if customer is already selected (e.g. from old input)
    if (customerSelect.value) {
      loadHistory(customerSelect.value);
    }
  }
});
</script>
@endsection
