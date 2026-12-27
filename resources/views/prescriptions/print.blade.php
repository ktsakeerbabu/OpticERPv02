<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Prescription — {{ $prescription->customer?->name }}</title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;font-size:12px;color:#000;background:#fff;padding:20px;max-width:720px;margin:0 auto;}
.no-print{margin-bottom:16px;display:flex;gap:8px;}
.btn{padding:8px 18px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;border:none;}
.btn-primary{background:#0ea5e9;color:#fff;}
.btn-ghost{background:#f1f5f9;color:#475569;border:1.5px solid #e2e8f0;}
.shop-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;padding-bottom:12px;}
.shop-logo{font-size:11px;color:#64748b;line-height:1.6;}
.shop-name-ar{font-family:'Amiri',serif;font-size:22px;font-weight:700;color:#1e293b;direction:rtl;}
.shop-name-en{font-size:18px;font-weight:800;color:#1e293b;letter-spacing:.5px;}
.shop-tag{font-size:9px;color:#64748b;letter-spacing:3px;text-transform:uppercase;}
.qr-box{width:80px;height:80px;background:#f8fafc;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;font-size:10px;color:#94a3b8;border-radius:4px;}
.order-title-box{border:2px solid #1e293b;text-align:center;padding:6px;margin-bottom:12px;}
.order-title{font-size:16px;font-weight:800;letter-spacing:1px;}
.order-title-ar{font-family:'Amiri',serif;font-size:16px;font-weight:700;direction:rtl;margin-left:20px;}
.info-row{display:flex;justify-content:space-between;margin-bottom:3px;font-size:12px;}
.info-label{font-weight:600;}
.rx-box{border:1px solid #d1d5db;border-radius:6px;padding:20px;margin-top:20px;}
.rx-table{width:100%;border-collapse:collapse;font-size:14px;}
.rx-table th,.rx-table td{border:1px solid #d1d5db;padding:12px 10px;text-align:center;}
.rx-table th{background:#f8fafc;font-weight:700;}
.rx-eye{font-weight:800;font-size:16px;}
@media print{
  .no-print{display:none !important;}
  body{padding:10px;}
  @page{size:A4;margin:10mm;}
}
</style>
<script>
window.onload = function() {
  window.print();
};
</script>
</head>
<body>
<div class="no-print">
  <button class="btn btn-primary" onclick="window.print()">🖨 Print</button>
  <button class="btn btn-ghost" onclick="window.history.back()">← Back</button>
</div>

@php $settings = \App\Models\Setting::all()->pluck('value','key'); @endphp
<div class="shop-header">
  <div style="display:flex;flex-direction:column;gap:4px;">
    @if($logo = $settings->get('company.logo'))
      <img src="{{ route('public.media', ['path' => $logo]) }}" alt="Company Logo" style="max-height:75px;max-width:200px;object-fit:contain;margin-bottom:4px;">
    @endif
    <div class="shop-name-ar">{{ $settings->get('invoice.company_name_ar', 'الدار للنظارات') }}</div>
    <div class="shop-name-en">{{ $settings->get('invoice.company_name_en', 'AL DAR OPTICS') }}</div>
    <div class="shop-tag">— OPTICAL —</div>
    <div class="shop-logo" style="margin-top:4px;">
      {{ $settings->get('invoice.address_en', 'LULU HYPERMARKET D RING ROAD, Q2') }}<br>
      Tel: {{ $settings->get('invoice.phone', '44652925') }}, Mob: {{ $settings->get('invoice.mobile', '31313598') }}<br>
      {{ $settings->get('invoice.website', 'www.aldaroptics.com') }}
    </div>
  </div>
  <div class="qr-box">QR<br>CODE</div>
</div>

<div class="order-title-box">
  <span class="order-title">PRESCRIPTION</span>
  <span class="order-title-ar">وصفة طبية</span>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;font-size:12px;">
  <div>
    <div class="info-row"><span class="info-label">Name / الاسم :</span> <span>{{ $prescription->customer?->name ?? '—' }}</span></div>
    <div class="info-row"><span class="info-label">Tel / رقم هاتف :</span> <span>{{ $prescription->customer?->phone ?? '—' }}</span></div>
  </div>
  <div style="text-align:right;">
    <div class="info-row" style="justify-content:flex-end;gap:10px;">
      <span class="info-label">Date / التاريخ :</span>
      <span style="font-weight:700;">{{ $prescription->prescribed_at?->format('d/m/y') }}</span>
    </div>
    @if($prescription->doctor_name)
    <div class="info-row" style="justify-content:flex-end;gap:10px;">
      <span class="info-label">Doctor / الدكتور :</span>
      <span style="font-weight:700;">{{ $prescription->doctor_name }}</span>
    </div>
    @endif
  </div>
</div>

<div class="rx-box">
  <table class="rx-table">
    <thead>
      <tr>
        <th></th>
        <th>SPH</th>
        <th>CYL</th>
        <th>AXIS</th>
        <th>ADD</th>
        <th>PD</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="rx-eye" style="color:#0ea5e9;">R (OD)</td>
        <td>{{ $prescription->od_sphere }}</td>
        <td>{{ $prescription->od_cylinder }}</td>
        <td>{{ $prescription->od_axis }}</td>
        <td>{{ $prescription->od_add }}</td>
        <td rowspan="2" style="vertical-align:middle;">{{ $prescription->pd }}</td>
      </tr>
      <tr>
        <td class="rx-eye" style="color:#14b8a6;">L (OS)</td>
        <td>{{ $prescription->os_sphere }}</td>
        <td>{{ $prescription->os_cylinder }}</td>
        <td>{{ $prescription->os_axis }}</td>
        <td>{{ $prescription->os_add }}</td>
      </tr>
    </tbody>
  </table>
  
  @if($prescription->lens_recommendation)
  <div style="margin-top:20px;">
    <span class="info-label">Recommendation / التوصية :</span>
    <span style="font-size:14px;font-weight:600;color:#0ea5e9;">{{ $prescription->lens_recommendation }}</span>
  </div>
  @endif

  @if($prescription->remarks)
  <div style="margin-top:10px;">
    <span class="info-label">Remarks / ملاحظات :</span>
    <p style="margin-top:4px;color:#475569;">{{ $prescription->remarks }}</p>
  </div>
  @endif
</div>

<div style="margin-top:60px;display:flex;justify-content:space-between;padding:0 40px;">
  <div style="text-align:center;border-top:1px solid #000;width:150px;padding-top:5px;">Customer Signature</div>
  <div style="text-align:center;border-top:1px solid #000;width:150px;padding-top:5px;">Optometrist</div>
</div>

</body>
</html>
