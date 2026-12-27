<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>{{ $sale->order_type === 'sales_order' ? 'Sales Order' : 'Invoice' }} — {{ $sale->invoice_no }}</title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;font-size:12px;color:#000;background:#fff;padding:20px;max-width:720px;margin:0 auto;}
.no-print{margin-bottom:16px;display:flex;gap:8px;}
.btn{padding:8px 18px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;border:none;}
.btn-primary{background:#0ea5e9;color:#fff;}
.btn-green{background:#22c55e;color:#fff;}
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
.items-table{width:100%;border-collapse:collapse;margin:12px 0;font-size:11.5px;}
.items-table th{background:#f8fafc;padding:7px 10px;border:1px solid #d1d5db;font-weight:700;font-size:11px;}
.items-table td{padding:7px 10px;border:1px solid #d1d5db;vertical-align:top;}
.items-table .ar{font-family:'Amiri',serif;font-size:12px;color:#64748b;direction:rtl;}
.totals-section{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:12px;}
.payment-box{border:1px solid #d1d5db;border-radius:6px;padding:10px 14px;}
.payment-row{display:flex;justify-content:space-between;padding:4px 0;font-size:12px;border-bottom:1px dashed #e5e7eb;}
.payment-row:last-child{border-bottom:none;}
.payment-row.total{font-weight:800;font-size:13px;color:#0ea5e9;}
.payment-row.balance{font-weight:800;font-size:13px;color:#ef4444;}
.rx-box{border:1px solid #d1d5db;border-radius:6px;padding:10px;}
.rx-table{width:100%;border-collapse:collapse;font-size:11px;}
.rx-table th,.rx-table td{border:1px solid #d1d5db;padding:5px 8px;text-align:center;}
.rx-table th{background:#f8fafc;font-weight:700;}
.rx-eye{font-weight:800;font-size:13px;}
.slman{display:flex;justify-content:space-between;margin-top:10px;font-size:12px;border-top:1px solid #d1d5db;padding-top:8px;}
.terms-box{border:2px solid #1e293b;border-radius:4px;padding:10px 14px;margin-top:14px;font-size:10px;line-height:1.7;}
.terms-box .ar{font-family:'Amiri',serif;font-size:12px;direction:rtl;text-align:right;}
.text-right{text-align:right;}
.font-bold{font-weight:700;}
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
  <a class="btn btn-green" href="{{ route('sales.orders.whatsapp', $sale) }}" target="_blank" rel="noopener">💬 Send WhatsApp</a>
  <button class="btn btn-ghost" onclick="window.history.back()">← Back</button>
</div>

{{-- SHOP HEADER (matching Al Dar Optics receipt) --}}
@php $settings = \App\Models\Setting::all()->pluck('value','key'); @endphp
@php $documentTitle = $sale->order_type === 'sales_order' ? 'Sales Order' : 'Invoice'; @endphp
<div class="shop-header">
  <div style="display:flex;flex-direction:column;gap:4px;">
    @if($logo = $settings->get('company.logo'))
      <img src="{{ route('public.media', ['path' => $logo]) }}" alt="Company Logo" style="max-height:75px;max-width:200px;object-fit:contain;margin-bottom:4px;">
    @endif
    @if($settings->get('invoice.company_name_ar'))<div class="shop-name-ar">{{ $settings->get('invoice.company_name_ar') }}</div>@endif
    @if($settings->get('invoice.company_name_en'))<div class="shop-name-en">{{ $settings->get('invoice.company_name_en') }}</div>@endif
    @if($settings->get('invoice.tagline_en'))<div class="shop-tag">{{ $settings->get('invoice.tagline_en') }}</div>@endif
    @if($settings->get('invoice.address_en') || $settings->get('invoice.phone') || $settings->get('invoice.mobile') || $settings->get('invoice.website'))
    <div class="shop-logo" style="margin-top:4px;">
      @if($settings->get('invoice.address_en')){{ $settings->get('invoice.address_en') }}<br>@endif
      @if($settings->get('invoice.phone') || $settings->get('invoice.mobile'))Tel: {{ $settings->get('invoice.phone') }}@if($settings->get('invoice.phone') && $settings->get('invoice.mobile')), @endif{{ $settings->get('invoice.mobile') }}<br>@endif
      @if($settings->get('invoice.website')){{ $settings->get('invoice.website') }}@endif
    </div>
    @endif
  </div>
  @if($settings->get('invoice.show_qr'))<div class="qr-box">QR<br>CODE</div>@endif
</div>

{{-- ORDER TITLE --}}
<div class="order-title-box">
  <span class="order-title">{{ $documentTitle }}</span>
  @if($settings->get('invoice.title_ar'))<span class="order-title-ar">{{ $settings->get('invoice.title_ar') }}</span>@endif
</div>

{{-- CUSTOMER + ORDER INFO --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;font-size:12px;">
  <div>
    <div class="info-row"><span class="info-label">Name / الاسم :</span> <span>{{ $sale->customer?->name ?? 'Walk-in' }}</span></div>
    <div class="info-row"><span class="info-label">Tel / رقم هاتف :</span> <span>{{ $sale->customer?->phone ?? '—' }}</span></div>
  </div>
  <div style="text-align:right;">
    <div class="info-row" style="justify-content:flex-end;gap:10px;">
      <span class="info-label">Order No / رقم :</span>
      <span style="font-weight:800;font-size:14px;color:#0ea5e9;">{{ $sale->branch?->name }} {{ $sale->invoice_no }}</span>
    </div>
    <div class="info-row" style="justify-content:flex-end;gap:10px;">
      <span class="info-label">Date / التاريخ :</span>
      <span style="font-weight:700;">{{ $sale->invoice_date?->format('d/m/y') }}</span>
    </div>
  </div>
</div>

{{-- ITEMS TABLE --}}
<table class="items-table">
  <thead>
    <tr>
      <th style="width:30px;text-align:center;">No<br><span style="font-weight:400;font-size:10px;">الرقم</span></th>
      <th style="text-align:left;">Item Description<br><span style="font-weight:400;font-size:10px;">تفاصيل الفنة</span></th>
      <th>Qty<br><span style="font-weight:400;font-size:10px;">الكمية</span></th>
      <th class="text-right">Price<br><span style="font-weight:400;font-size:10px;">السعر</span></th>
      <th class="text-right">Disc<br><span style="font-weight:400;font-size:10px;">الحصم</span></th>
      <th class="text-right">Total<br><span style="font-weight:400;font-size:10px;">المجموع</span></th>
    </tr>
  </thead>
  <tbody>
    @foreach($sale->items as $i => $item)
    <tr>
      <td style="text-align:center;">{{ $i+1 }}</td>
      <td>
        <div class="font-bold">{{ $item->product?->name }}</div>
        @if($item->product?->brand)<div class="ar">{{ $item->product->brand?->name }}</div>@endif
      </td>
      <td style="text-align:center;">{{ number_format($item->quantity,2) }}</td>
      <td class="text-right">{{ number_format($item->unit_price,2) }}</td>
      <td class="text-right">{{ number_format($item->discount_amount,2) }}</td>
      <td class="text-right font-bold">{{ number_format($item->line_total,2) }}</td>
    </tr>
    @endforeach
    @for($i=count($sale->items);$i<6;$i++)
    <tr style="height:28px;"><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    @endfor
    {{-- Total row --}}
    <tr style="font-weight:700;background:#f8fafc;">
      <td colspan="2" style="text-align:right;">Total Amount / المجموع :</td>
      <td style="text-align:center;">{{ number_format($sale->total_quantity,2) }}</td>
      <td class="text-right">{{ number_format($sale->gross_amount,2) }}</td>
      <td class="text-right">{{ number_format($sale->item_discount_amount,2) }}</td>
      <td class="text-right" style="font-size:14px;color:#0ea5e9;">{{ number_format($sale->grand_total,2) }}</td>
    </tr>
  </tbody>
</table>

{{-- PAYMENT + PRESCRIPTION --}}
<div class="totals-section">
  <div class="payment-box">
    <div style="font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#64748b;margin-bottom:6px;">Advance / المقدم</div>
    <div class="payment-row"><span>By Cash / النقد :</span><span>{{ number_format($sale->by_cash,2) }}</span></div>
    <div class="payment-row"><span>By C.C / البطاقة :</span><span>{{ number_format($sale->by_card,2) }}</span></div>
    <div class="payment-row"><span>By Gift / الهدية :</span><span>{{ number_format($sale->by_gift,2) }}</span></div>
    @if($sale->by_insurance > 0)
    <div class="payment-row"><span>Insurance: {{ $sale->insurance_company }} :</span><span>{{ number_format($sale->by_insurance,2) }}</span></div>
    @endif
    @if($sale->by_bank > 0)
    <div class="payment-row"><span>By Bank :</span><span>{{ number_format($sale->by_bank,2) }}</span></div>
    @endif
    <div class="payment-row total"><span>Total Paid :</span><span>{{ number_format($sale->amount_paid,2) }}</span></div>
    <div class="payment-row balance"><span>Balance / الرصيد :</span><span>{{ number_format($sale->balance_amount,2) }}</span></div>
  </div>

  <div class="rx-box">
    @if($sale->prescription)
    @if($sale->prescription->doctor_name)<div style="font-size:10px;font-weight:700;margin-bottom:4px;color:var(--text-1);">DR: {{ $sale->prescription->doctor_name }}</div>@endif
    <table class="rx-table">
      <thead>
        <tr>
          <th></th>
          <th>SPH</th>
          <th>CYL</th>
          <th>AXIS</th>
          <th>ADD</th>
          <th>IPD</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="rx-eye" style="color:#0ea5e9;">R</td>
          <td>{{ $sale->prescription->od_sphere }}</td>
          <td>{{ $sale->prescription->od_cylinder }}</td>
          <td>{{ $sale->prescription->od_axis }}</td>
          <td>{{ $sale->prescription->od_add }}</td>
          <td>{{ $sale->prescription->pd }}</td>
        </tr>
        <tr>
          <td class="rx-eye" style="color:#14b8a6;">L</td>
          <td>{{ $sale->prescription->os_sphere }}</td>
          <td>{{ $sale->prescription->os_cylinder }}</td>
          <td>{{ $sale->prescription->os_axis }}</td>
          <td>{{ $sale->prescription->os_add }}</td>
          <td>{{ $sale->prescription->pd }}</td>
        </tr>
      </tbody>
    </table>
    @else
    <div style="color:#94a3b8;text-align:center;padding:20px;">No prescription on file</div>
    @endif
  </div>
</div>

{{-- SALES PERSON --}}
<div class="slman">
  <div><span style="font-family:'Amiri',serif;font-size:13px;">شخص المبيعات : SL Man/</span></div>
  <div style="font-weight:700;font-size:14px;">{{ $sale->employee?->name ?? '—' }}</div>
</div>

{{-- TERMS --}}
@if($settings->get('invoice.thank_you_en') || $settings->get('invoice.thank_you_ar') || $settings->get('invoice.terms_en') || $settings->get('invoice.terms_ar'))
<div class="terms-box">
  @if($settings->get('invoice.thank_you_en'))<div style="text-align:center;font-weight:800;font-style:italic;margin-bottom:4px;">{!! nl2br(e($settings->get('invoice.thank_you_en'))) !!}</div>@endif
  @if($settings->get('invoice.thank_you_ar'))<div class="ar" style="text-align:center;margin-bottom:6px;">{!! nl2br(e($settings->get('invoice.thank_you_ar'))) !!}</div>@endif
  @if($settings->get('invoice.terms_en'))<div style="font-weight:800;margin-bottom:2px;">Terms &amp; Conditions (EN)</div>{!! nl2br(e($settings->get('invoice.terms_en'))) !!}@endif
  @if($settings->get('invoice.terms_ar'))<div class="ar" style="margin-top:6px;">{!! nl2br(e($settings->get('invoice.terms_ar'))) !!}</div>@endif
</div>
@endif
<script>
  window.onload = function() {
    window.print();
  };
</script>
</body>
</html>
