@extends('layouts.app')
@section('title', 'POS — Point of Sale')

@section('content')

{{-- ══ TOP TOOLBAR ══ --}}
<div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:8px 14px;margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
  <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
    <div class="page-title" style="font-size:14px;margin-right:10px;">💳 POS — Point of Sale</div>
    <button type="button" id="btn-find-pending" class="btn btn-ghost btn-sm" style="color:var(--c-orange);border-color:var(--c-orange);background:var(--c-orange-l);">🔍 Find Pending Order</button>
    <a href="{{ route('sales.orders.create') }}" class="btn btn-ghost btn-sm">Full Order Screen</a>
    <button type="button" onclick="window.location.reload()" class="btn btn-ghost btn-sm">🔄 New Bill</button>
  </div>
  <div style="display:flex;align-items:center;gap:10px;">
    <span style="font-size:12px;color:var(--text-3);">
      Location: <strong>{{ auth()->user()?->name ?? 'Q2 QATAR2' }}</strong> &nbsp;|&nbsp;
      Counter: <strong>01</strong>
    </span>
  </div>
</div>

{{-- Pending order banner --}}
<div id="pending-banner" style="display:none;background:linear-gradient(135deg,var(--c-orange-l),#fffbeb);border:1.5px solid var(--c-orange);border-radius:var(--radius-lg);padding:14px 18px;margin-bottom:16px;">
  <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
    <div>
      <div style="font-weight:700;color:var(--c-orange);font-size:14px;" id="banner-title">Pending Order Loaded</div>
      <div style="font-size:12px;color:var(--text-2);margin-top:2px;" id="banner-info"></div>
    </div>
    <div style="display:flex;align-items:center;gap:12px;">
      <div style="text-align:right;">
        <div style="font-size:11px;color:var(--text-3);">Balance to Collect</div>
        <div id="banner-balance" style="font-family:var(--font-display);font-size:22px;font-weight:700;color:var(--c-red);">0.00</div>
      </div>
      <button type="button" id="btn-clear-pending" class="btn btn-ghost btn-sm">✕ Clear</button>
    </div>
  </div>
</div>

<form method="post" action="{{ route('sales.orders.store') }}" id="pos-form">
@csrf
<input type="hidden" name="job_status" value="delivered">
<input type="hidden" name="order_type" id="pos-order-type" value="pos_sale">
<input type="hidden" name="original_sale_id" id="pos-original-id" value="">
<input type="hidden" id="pos-orig-total" value="0">
<input type="hidden" id="pos-orig-advance" value="0">

<div style="display:grid;grid-template-columns:1fr 280px;gap:12px;align-items:start;" class="so-layout">

{{-- ══ LEFT MAIN ══ --}}
<div style="display:flex;flex-direction:column;gap:10px;">

  {{-- Customer Info + Order Details --}}
  <div style="display:grid;grid-template-columns:1fr auto;gap:10px;">
    
    {{-- Customer Box --}}
    <div class="card card-pad" style="padding:12px;">
      <div style="font-size:11px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;padding-bottom:6px;border-bottom:1px solid var(--border);">Customer Info</div>
      <input type="hidden" name="customer_id" id="customer_id">

      <div style="display:grid;grid-template-columns:auto 1fr auto 60px auto 60px;gap:6px;align-items:center;margin-bottom:6px;">
        <label style="font-size:11px;font-weight:600;color:var(--text-2);white-space:nowrap;">Tel/Mob. No</label>
        <div style="display:flex;gap:4px;">
          <input type="text" id="mobile_number" placeholder="Enter mobile…"
            style="flex:1;min-width:0;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 8px;font-size:13px;outline:none;"
            onfocus="this.style.borderColor='var(--border-focus)'" onblur="this.style.borderColor='var(--border)'">
          <button type="button" id="btn-lookup" style="padding:5px 10px;background:var(--c-primary);color:#fff;border:none;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;white-space:nowrap;">Find</button>
          <button type="button" id="btn-new-cust" style="padding:5px 10px;background:var(--bg);color:var(--text-2);border:1.5px solid var(--border);border-radius:6px;font-size:11px;cursor:pointer;white-space:nowrap;">+ New</button>
        </div>
        <label style="font-size:11px;font-weight:600;color:var(--text-2);white-space:nowrap;">D.O.B</label>
        <div id="f-dob" style="font-size:12px;padding:5px 6px;background:var(--bg);border-radius:4px;text-align:center;">—</div>
        <label style="font-size:11px;font-weight:600;color:var(--text-2);">Age:</label>
        <div id="f-age" style="font-size:12px;padding:5px 6px;background:var(--bg);border-radius:4px;text-align:center;">—</div>
      </div>

      <div style="display:grid;grid-template-columns:auto 1fr;gap:6px;align-items:center;row-gap:5px;">
        <label style="font-size:11px;font-weight:600;color:var(--text-2);">Name</label>
        <div id="f-name" style="font-size:13px;font-weight:600;padding:4px 8px;background:var(--c-primary-l);border-radius:4px;color:var(--c-primary-d);">—</div>
        
        <label style="font-size:11px;font-weight:600;color:var(--text-2);">Address</label>
        <div id="f-address" style="font-size:12px;padding:4px 8px;background:var(--bg);border-radius:4px;">—</div>

        <label style="font-size:11px;font-weight:600;color:var(--text-2);">Remarks</label>
        <input type="text" name="remarks" id="f-remarks" style="font-size:12px;padding:4px 8px;background:var(--bg);border:1.5px solid var(--border);border-radius:4px;outline:none;" onfocus="this.style.borderColor='var(--border-focus)'" onblur="this.style.borderColor='var(--border)'">
      </div>
    </div>

    {{-- Bill Details --}}
    <div class="card card-pad" style="padding:12px;min-width:270px;">
      <div style="display:grid;grid-template-columns:auto 1fr;gap:5px;align-items:center;row-gap:6px;font-size:12px;">
        <label style="font-weight:600;color:var(--text-2);white-space:nowrap;">Invoice No.</label>
        <div style="background:var(--c-primary-l);border:1.5px solid var(--c-primary);border-radius:6px;padding:4px 12px;font-family:var(--font-display);font-size:16px;font-weight:700;color:var(--c-primary-d);text-align:right;">AUTO</div>

        <label style="font-weight:600;color:var(--text-2);white-space:nowrap;">Date</label>
        <input type="date" name="invoice_date" value="{{ date('Y-m-d') }}"
          style="background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;outline:none;">

        <label style="font-weight:600;color:var(--text-2);white-space:nowrap;">Sales Person</label>
        <select name="employee_id" id="sel-salesperson"
          style="background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;outline:none;">
          <option value="">Select…</option>
          @foreach($salesPersons as $sp)
          <option value="{{ $sp->id }}">{{ $sp->name }}</option>
          @endforeach
        </select>

        <label style="font-weight:600;color:var(--text-2);">Branch</label>
        <select name="branch_id" required
          style="background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;outline:none;">
          @foreach($branches as $b)
          <option value="{{ $b->id }}">{{ $b->name }}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>

  {{-- Prescription --}}
  <div class="card card-pad" id="rx-panel" style="padding:10px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;flex-wrap:wrap;">
      <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);">👁 Prescription (Optional)</span>
      <input type="text" name="prescribed_by" id="pos-doctor-name" placeholder="Optometrist Name (manual)"
        style="background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 10px;font-size:12px;outline:none;max-width:240px;">
      <button type="button" id="btn-toggle-rx" style="font-size:11px;color:var(--text-3);cursor:pointer;background:none;border:none;margin-left:auto;">▲ Hide</button>
    </div>
    <div id="rx-body">
      <div style="border:1.5px solid var(--border);border-radius:var(--radius-md);overflow:hidden;">
        <table style="width:100%;border-collapse:collapse;font-size:12px;">
          <thead>
            <tr style="background:var(--bg);">
              <th style="padding:7px 12px;text-align:left;font-weight:700;color:var(--text-3);width:40px;"></th>
              <th style="padding:7px 10px;text-align:center;font-weight:700;color:var(--text-3);">SPH</th>
              <th style="padding:7px 10px;text-align:center;font-weight:700;color:var(--text-3);">CYL</th>
              <th style="padding:7px 10px;text-align:center;font-weight:700;color:var(--text-3);">AXIS</th>
              <th style="padding:7px 10px;text-align:center;font-weight:700;color:var(--text-3);">ADD</th>
              <th style="padding:7px 10px;text-align:center;font-weight:700;color:var(--text-3);">IPD</th>
            </tr>
          </thead>
          <tbody>
            @foreach([['R','od','var(--c-primary-d)'],['L','os','var(--c-teal)']] as [$eye,$pre,$col])
            <tr style="border-top:1px solid var(--border);">
              <td style="padding:6px 12px;font-weight:800;color:{{ $col }};font-size:14px;">{{ $eye }}</td>
              @foreach(['sphere','cylinder','axis','add'] as $f)
              <td style="padding:4px 6px;">
                <input type="text" id="{{ $pre }}_{{ $f }}" name="{{ $pre }}_{{ $f }}" placeholder="—"
                  style="width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 4px;font-size:12px;text-align:center;outline:none;"
                  onfocus="this.style.borderColor='var(--border-focus)'" onblur="this.style.borderColor='var(--border)'">
              </td>
              @endforeach
              <td style="padding:4px 6px;">
                <input type="text" id="{{ $pre }}_ipd" name="{{ $pre }}_ipd" placeholder="—"
                  style="width:60px;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 4px;font-size:12px;text-align:center;outline:none;">
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div style="margin-top:8px;display:flex;align-items:center;gap:8px;">
        <label style="font-size:11px;font-weight:700;color:var(--text-3);text-transform:uppercase;white-space:nowrap;">Rx Remark</label>
        <input type="text" name="prescription_remark" id="rx-remark" placeholder="Enter prescription remark…"
          style="flex:1;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;outline:none;">
      </div>
    </div>
  </div>

  {{-- Items Entry --}}
  <div class="card" style="overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;border-bottom:1px solid var(--border);background:var(--bg);">
      <div style="display:flex;gap:6px;align-items:center;">
        <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);">Item Entry</span>
        <button type="button" id="btn-item-search" class="btn btn-primary btn-sm" style="padding:4px 12px;font-size:11px;">🔍 Search / Barcode</button>
      </div>
      <button type="button" id="add-row" class="btn btn-ghost btn-sm" style="font-size:11px;">+ Add Row</button>
    </div>

    {{-- Quick barcode scan --}}
    <div style="padding:6px 12px;border-bottom:1px solid var(--border);background:var(--surface);">
      <div style="position:relative;">
        <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px;color:var(--text-3);">🔖</span>
        <input type="text" id="barcode-input" placeholder="Scan barcode or type SKU + Enter…"
          style="width:100%;padding:6px 12px 6px 32px;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;font-size:13px;outline:none;"
          onfocus="this.style.borderColor='var(--border-focus)'" onblur="this.style.borderColor='var(--border)'">
      </div>
    </div>

    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:12px;" id="items-table">
        <thead>
          <tr style="background:var(--bg);border-bottom:2px solid var(--border);">
            <th style="padding:8px 10px;text-align:center;font-weight:700;color:var(--text-3);width:40px;">S.No</th>
            <th style="padding:8px 10px;text-align:left;font-weight:700;color:var(--text-3);">Item Name</th>
            <th style="padding:8px 10px;text-align:left;font-weight:700;color:var(--text-3);width:110px;">Item Code</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);width:60px;">Qty</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);width:90px;">Price</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);width:120px;">Disc. % / Amt</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);width:100px;">Amount</th>
            <th style="width:28px;"></th>
          </tr>
        </thead>
        <tbody id="items-tbody">
          @for($r=0;$r<8;$r++)
          <tr class="item-row" style="border-bottom:1px solid var(--border);height:36px;" data-empty="{{ $r>0?'true':'false' }}">
            <td style="padding:4px 10px;text-align:center;color:var(--text-3);" class="s-no">{{ $r+1 }}</td>
            <td style="padding:3px 4px;">
              <div style="display:flex;align-items:center;gap:4px;">
                <input type="hidden" name="items[{{ $r }}][product_id]" class="item-pid" value="">
                <input type="text" class="item-name" placeholder="{{ $r===0?'Click Search or scan barcode…':'' }}"
                  style="flex:1;background:{{ $r===0?'var(--bg)':'transparent' }};border:{{ $r===0?'1.5px solid var(--border)':'none' }};border-radius:4px;padding:4px 6px;font-size:12px;outline:none;cursor:pointer;"
                  readonly onfocus="if(!this.value)openItemSearch();">
              </div>
            </td>
            <td style="padding:3px 4px;"><input type="text" class="item-sku" readonly style="width:100%;background:transparent;border:none;font-size:11px;font-family:monospace;color:var(--text-3);outline:none;"></td>
            <td style="padding:3px 4px;"><input type="number" name="items[{{ $r }}][quantity]" class="item-qty" value="{{ $r===0?1:'' }}" min="1" style="width:100%;background:transparent;border:none;font-size:12px;text-align:right;outline:none;"></td>
            <td style="padding:3px 4px;"><input type="number" step="0.01" name="items[{{ $r }}][unit_price]" class="item-price" style="width:100%;background:transparent;border:none;font-size:12px;text-align:right;outline:none;"></td>
            <td style="padding:3px 2px;">
              <div style="display:flex;gap:2px;align-items:center;">
                <input type="number" step="0.01" class="item-disc-pct" value="" placeholder="%" style="width:45px;background:transparent;border:none;font-size:11px;text-align:right;outline:none;" min="0" max="100">
                <span style="font-size:10px;color:var(--text-3);">%</span>
                <input type="number" step="0.01" name="items[{{ $r }}][discount_amount]" class="item-disc" value="0" style="width:55px;background:transparent;border:none;font-size:11px;text-align:right;outline:none;">
              </div>
            </td>
            <td style="padding:4px 10px;text-align:right;font-weight:700;color:var(--text-1);"><span class="line-total"></span></td>
            <td style="padding:3px 4px;text-align:center;"><button type="button" class="remove-row" style="color:var(--c-red);font-size:16px;cursor:pointer;background:none;border:none;line-height:1;display:none;">×</button></td>
          </tr>
          @endfor
        </tbody>
      </table>
    </div>
  </div>

</div>{{-- end left --}}

{{-- ══ RIGHT COLUMN ══ --}}
<div style="display:flex;flex-direction:column;gap:10px;">

  {{-- Totals --}}
  <div class="card card-pad" style="padding:12px;">
    <div style="display:flex;flex-direction:column;gap:8px;font-size:13px;">
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Total Qty</span>
        <span id="total-qty" style="font-weight:700;font-family:var(--font-display);">0</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Gross</span>
        <span id="gross-amount" style="font-weight:700;">0.00</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Item Disc.</span>
        <span id="item-disc" style="font-weight:700;color:var(--c-green);">0.00</span>
      </div>
      <div class="divider" style="margin:4px 0;"></div>
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Discount</span>
        <input type="number" step="0.01" name="invoice_discount" id="inv-disc" value="0"
          style="width:90px;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;text-align:right;outline:none;">
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Tax %</span>
        <input type="number" step="0.01" name="tax_percent" id="tax-pct" value="0"
          style="width:60px;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 6px;font-size:12px;text-align:right;outline:none;">
      </div>
      <div class="divider" style="margin:2px 0;"></div>
      <div style="display:flex;justify-content:space-between;align-items:center;background:var(--c-primary);border-radius:var(--radius-md);padding:10px 12px;">
        <span style="font-family:var(--font-display);font-size:16px;font-weight:800;color:#fff;">Total</span>
        <span id="final-total" style="font-family:var(--font-display);font-size:24px;font-weight:800;color:#fff;">0.00</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;background:var(--c-red-l);border-radius:var(--radius-md);padding:8px 12px;">
        <span style="font-size:13px;font-weight:700;color:var(--c-red);">Balance Due</span>
        <span id="balance-due" style="font-family:var(--font-display);font-size:18px;font-weight:800;color:var(--c-red);">0.00</span>
      </div>
    </div>
  </div>

  {{-- Collection Info --}}
  <div class="card card-pad" style="padding:12px;">
    <div style="font-size:11px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid var(--border);">Collection Info</div>
    <div style="display:flex;flex-direction:column;gap:7px;font-size:12px;">
      
      {{-- Pending order advance info --}}
      <div id="pos-advance-info" style="display:none;background:var(--c-green-l);border:1px solid var(--c-green);border-radius:6px;padding:8px;margin-bottom:5px;">
        <div style="display:flex;justify-content:space-between;font-size:11px;"><span style="color:var(--text-2);">Order Total</span><span id="adv-order-total" style="font-weight:700;">0.00</span></div>
        <div style="display:flex;justify-content:space-between;font-size:11px;"><span style="color:var(--text-2);">Advance Paid</span><span id="adv-paid" style="font-weight:700;color:var(--c-green);">0.00</span></div>
        <div style="display:flex;justify-content:space-between;border-top:1px dashed var(--c-green);margin-top:4px;padding-top:4px;"><span style="font-weight:700;">Bal Due</span><span id="adv-bal" style="font-weight:800;color:var(--c-red);">0.00</span></div>
      </div>

      <div style="display:flex;align-items:center;gap:6px;">
        <input type="checkbox" id="chk-cash" class="pay-chk" style="width:14px;height:14px;accent-color:var(--c-primary);">
        <label for="chk-cash" style="font-weight:600;color:var(--text-2);min-width:70px;">By Cash</label>
        <input type="number" step="0.01" name="by_cash" id="by-cash" value="" placeholder="0.00"
          style="flex:1;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;text-align:right;outline:none;">
      </div>

      <div style="display:flex;flex-direction:column;gap:4px;">
        <div style="display:flex;align-items:center;gap:6px;">
          <input type="checkbox" id="chk-cc" class="pay-chk" style="width:14px;height:14px;accent-color:var(--c-primary);">
          <label for="chk-cc" style="font-weight:600;color:var(--text-2);min-width:70px;">By Card</label>
          <input type="number" step="0.01" name="by_card" id="by-card" value="" placeholder="0.00"
            style="flex:1;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;text-align:right;outline:none;">
        </div>
        <div id="cc-details" style="display:none;margin-left:24px;">
          <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
            <select name="card_type" id="card-type" style="background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:11px;outline:none;min-width:100px;">
              <option value="">Card Type…</option>
              <option value="Visa">Visa</option>
              <option value="Mastercard">Mastercard</option>
              <option value="Amex">Amex</option>
              <option value="Diners">Diners</option>
              <option value="Other">Other</option>
            </select>
            <input type="text" name="card_ref_number" id="card-ref" placeholder="Card Ref. No…"
              style="flex:1;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:11px;outline:none;min-width:100px;">
          </div>
        </div>
      </div>

      <div style="display:flex;align-items:center;gap:6px;">
        <input type="checkbox" id="chk-ins" class="pay-chk" style="width:14px;height:14px;accent-color:var(--c-primary);">
        <label for="chk-ins" style="font-weight:600;color:var(--text-2);min-width:70px;">By Insurance</label>
        <select name="insurance_company" id="insurance-co"
          style="flex:1;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 6px;font-size:11px;outline:none;">
          <option value="">Select…</option>
          <option>QLM</option><option>DAMAN</option><option>BUPA</option><option>NEXTCARE</option><option>ALLIANZ</option>
        </select>
        <input type="number" step="0.01" name="by_insurance" id="by-ins" value="" placeholder="0.00"
          style="flex:1;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;text-align:right;outline:none;">
      </div>

      <div style="display:flex;align-items:center;gap:6px;">
        <input type="checkbox" id="chk-gift" class="pay-chk" style="width:14px;height:14px;accent-color:var(--c-primary);">
        <label for="chk-gift" style="font-weight:600;color:var(--text-2);min-width:70px;">By Gift</label>
        <input type="number" step="0.01" name="by_gift" id="by-gift" value="" placeholder="0.00"
          style="flex:1;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;text-align:right;outline:none;">
      </div>

      <div class="divider" style="margin:4px 0;"></div>
      <div style="display:flex;justify-content:space-between;font-weight:700;font-size:13px;padding:6px 0;">
        <span>Total Paid</span>
        <span id="total-paid" style="color:var(--c-green);">0.00</span>
      </div>
    </div>
  </div>

  {{-- Action Button --}}
  <div class="card card-pad" style="padding:12px;">
    <div style="display:flex;flex-direction:column;gap:8px;">
      <button type="submit" form="pos-form" id="pos-submit-btn" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-size:15px;font-weight:700;">✓ Complete Sale</button>
      <a href="{{ route('sales.index') }}" class="btn btn-red" style="font-weight:600;justify-content:center;">✕ Exit</a>
    </div>
  </div>
</div>{{-- end right --}}
</div>{{-- end grid --}}
<input type="hidden" name="invoice_discount_percent" value="0">
<input type="hidden" name="other_tax_percent" value="0">
<input type="hidden" name="by_bank" value="0">
<input type="hidden" name="by_gift" value="0">
</form>

{{-- ════ MODALS ════ --}}
{{-- Customer Search Modal --}}
<div id="modal-customer-search" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:500;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
  <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:680px;max-height:85vh;display:flex;flex-direction:column;overflow:hidden;">
    <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
      <div style="font-family:var(--font-display);font-size:15px;font-weight:700;">👤 Select Customer</div>
      <button id="close-customer-modal" style="width:30px;height:30px;border-radius:50%;background:var(--bg);border:none;cursor:pointer;font-size:18px;color:var(--text-2);">×</button>
    </div>
    <div style="padding:12px 18px;border-bottom:1px solid var(--border);">
      <input type="text" id="customer-modal-search" placeholder="Search by name, phone, email or code…"
        style="width:100%;background:var(--bg);border:2px solid var(--border);border-radius:var(--radius-md);padding:10px 14px;font-size:14px;outline:none;">
    </div>
    <div style="overflow-y:auto;flex:1;">
      <table style="width:100%;border-collapse:collapse;font-size:12px;" id="customer-modal-table">
        <thead style="position:sticky;top:0;background:var(--bg);z-index:1;">
          <tr>
            <th style="padding:8px 14px;text-align:left;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Customer</th>
            <th style="padding:8px 10px;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Phone</th>
            <th style="padding:8px 10px;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Code</th>
            <th style="padding:8px 10px;border-bottom:2px solid var(--border);"></th>
          </tr>
        </thead>
        <tbody id="customer-modal-body"></tbody>
      </table>
    </div>
  </div>
</div>

{{-- Pending Orders Modal --}}
<div id="modal-pending" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:500;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
  <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:640px;padding:24px;max-height:90vh;display:flex;flex-direction:column;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
      <div style="font-family:var(--font-display);font-size:16px;font-weight:700;">⏳ Pending Orders</div>
      <button id="close-pending" style="width:32px;height:32px;border-radius:50%;background:var(--bg);border:none;cursor:pointer;font-size:18px;color:var(--text-2);">×</button>
    </div>
    <input type="text" id="pending-search" placeholder="Search invoice #, customer name or mobile…"
      style="width:100%;background:var(--bg);border:2px solid var(--border);border-radius:var(--radius-md);padding:11px 16px;font-size:14px;outline:none;margin-bottom:12px;font-family:inherit;">
    <div id="pending-list" style="overflow-y:auto;flex:1;"></div>
  </div>
</div>

{{-- Item Search Modal --}}
<div id="modal-item-search" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:500;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
  <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:680px;max-height:85vh;display:flex;flex-direction:column;overflow:hidden;">
    <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
      <div style="font-family:var(--font-display);font-size:15px;font-weight:700;">🔍 Select Item</div>
      <button id="close-item-modal" style="width:30px;height:30px;border-radius:50%;background:var(--bg);border:none;cursor:pointer;font-size:18px;color:var(--text-2);">×</button>
    </div>
    <div style="padding:12px 18px;border-bottom:1px solid var(--border);">
      <input type="text" id="item-modal-search" placeholder="Search by name, SKU, barcode…"
        style="width:100%;background:var(--bg);border:2px solid var(--border);border-radius:var(--radius-md);padding:10px 14px;font-size:14px;outline:none;">
    </div>
    <div style="overflow-y:auto;flex:1;">
      <table style="width:100%;border-collapse:collapse;font-size:12px;" id="item-modal-table">
        <thead style="position:sticky;top:0;background:var(--bg);z-index:1;">
          <tr>
            <th style="padding:8px 14px;text-align:left;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Item Name</th>
            <th style="padding:8px 10px;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">SKU</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Price</th>
            <th style="padding:8px 10px;border-bottom:2px solid var(--border);"></th>
          </tr>
        </thead>
        <tbody id="item-modal-body"></tbody>
      </table>
    </div>
  </div>
</div>

{{-- New Customer Modal --}}
<div id="modal-new-cust" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:500;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
  <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:460px;padding:24px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
      <div style="font-family:var(--font-display);font-size:16px;font-weight:700;">👤 Add New Customer</div>
      <button id="close-new-cust" style="width:30px;height:30px;border-radius:50%;background:var(--bg);border:none;cursor:pointer;font-size:18px;color:var(--text-2);">×</button>
    </div>
    <form id="form-new-cust" method="post" action="{{ route('customers.store') }}">
      @csrf
      <div class="input-group">
        <div class="field"><label>Full Name *</label><input type="text" name="name" required></div>
        <div class="field"><label>Mobile *</label><input type="text" name="phone" id="nc-phone"></div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:12px;">
        <button type="button" id="cancel-new-cust" class="btn btn-ghost">Cancel</button>
        <button type="submit" class="btn btn-primary">✓ Save Customer</button>
      </div>
    </form>
  </div>
</div>

@push('styles')
<style>
@media(max-width:980px){.so-layout{grid-template-columns:1fr !important;}}
.item-row td input:focus{border-color:var(--border-focus) !important;background:var(--surface) !important;border:1.5px solid var(--border-focus) !important;border-radius:4px;}
</style>
@endpush

@push('scripts')
<script>
(function(){
'use strict';

var PRODUCTS = {!! json_encode($products->map(fn($p)=>[
  'id'=>$p->id,'name'=>$p->name,'sku'=>$p->sku,'barcode'=>$p->barcode,
  'selling_price'=>(float)$p->selling_price,
  'stocks'=>$p->stocks->mapWithKeys(fn($s)=>[(string)$s->branch_id=>(int)$s->quantity])->all(),
])->values()) !!};

var selectedRow = null;
var pendingAll  = [];

function $(id){return document.getElementById(id);}
function setTxt(id,v){var e=$(id);if(e)e.textContent=v;}
function getNum(id){var e=$(id);return e?parseFloat(e.value)||0:0;}
function selectedBranchId(){return document.querySelector('select[name="branch_id"]')?.value||'';}
function warnIfOutOfStock(product,row){
  var available=Number(product.stocks?.[selectedBranchId()] ?? 0);
  var requested=Number(row.querySelector('.item-qty')?.value||1);
  if(available<requested){
    alert('Stock not available for '+product.name+'. Available: '+available+', requested: '+requested+'. Press OK to continue billing.');
  }
}

/* ── Totals ── */
function recalc(){
  var qty=0,gross=0,itemDisc=0,sub=0;
  document.querySelectorAll('#items-tbody .item-row').forEach(function(row){
    var pidEl=row.querySelector('.item-pid');
    if(!pidEl||!pidEl.value) return;
    var q=parseFloat(row.querySelector('.item-qty').value)||0;
    var p=parseFloat(row.querySelector('.item-price').value)||0;
    var d=parseFloat(row.querySelector('.item-disc').value)||0;
    var lg=q*p,ln=Math.max(0,lg-d);
    qty+=q;gross+=lg;itemDisc+=d;sub+=ln;
    row.querySelector('.line-total').textContent=ln.toFixed(2);
    row.querySelector('.remove-row').style.display=pidEl.value?'':'none';
  });
  setTxt('total-qty',qty); setTxt('gross-amount',gross.toFixed(2));
  setTxt('item-disc',itemDisc.toFixed(2));

  var invD=getNum('inv-disc');
  var taxP=getNum('tax-pct');
  var taxable=Math.max(0,sub-invD);
  var grand=Math.max(0,taxable+taxable*taxP/100);

  // Pending order handling: Total must remain full order total, advance must be included in paid.
  var isPending = $('pos-original-id').value !== '';
  var displayTotal = grand;
  var basePaid = 0;
  
  if(isPending) {
    var origTotal = parseFloat($('pos-orig-total').value) || 0;
    var origAdvance = parseFloat($('pos-orig-advance').value) || 0;
    displayTotal = origTotal;
    basePaid = origAdvance;
  }

  setTxt('final-total',displayTotal.toFixed(2));

  var currentPaid=['by-cash','by-card','by-ins','by-gift'].reduce(function(s,id){return s+getNum(id);},0);
  var totalPaid = basePaid + currentPaid;
  setTxt('total-paid',totalPaid.toFixed(2));
  var bal=Math.max(0,displayTotal-totalPaid);
  setTxt('balance-due',bal.toFixed(2));
  $('balance-due').style.color=bal>0.01?'var(--c-red)':'var(--c-green)';
}

/* ── Row Logic ── */
function wireRow(row){
  ['item-qty','item-price','item-disc','item-disc-pct'].forEach(function(cls){
    var el=row.querySelector('.'+cls);
    if(el){
      if(cls==='item-disc-pct'){
        el.addEventListener('input',function(){
          var pct=parseFloat(this.value)||0;
          var p=parseFloat(row.querySelector('.item-price').value)||0;
          var q=parseFloat(row.querySelector('.item-qty').value)||0;
          row.querySelector('.item-disc').value=(p*q*pct/100).toFixed(2);
          recalc();
        });
      } else if(cls==='item-disc'){
        el.addEventListener('input',function(){ var p=row.querySelector('.item-disc-pct'); if(p)p.value=''; recalc(); });
      } else {
        el.addEventListener('input',recalc);
        if(cls==='item-qty') el.addEventListener('change',function(){
          var product=PRODUCTS.find(function(p){return String(p.id)===String(row.querySelector('.item-pid')?.value);});
          if(product) warnIfOutOfStock(product,row);
        });
      }
    }
  });
  row.querySelector('.item-name').addEventListener('click',function(){ selectedRow=row; openItemSearch(); });
  row.querySelector('.remove-row').addEventListener('click',function(){ clearRow(row); recalc(); });
}

function clearRow(row){
  row.querySelector('.item-pid').value='';
  row.querySelector('.item-name').value='';
  row.querySelector('.item-sku').value='';
  row.querySelector('.item-qty').value='';
  row.querySelector('.item-price').value='';
  row.querySelector('.item-disc').value='0';
  row.querySelector('.line-total').textContent='';
  row.querySelector('.remove-row').style.display='none';
}

function fillRow(row,p){
  row.querySelector('.item-pid').value=p.id;
  row.querySelector('.item-name').value=p.name;
  row.querySelector('.item-sku').value=p.sku||'';
  if(!row.querySelector('.item-qty').value) row.querySelector('.item-qty').value=1;
  row.querySelector('.item-price').value=p.selling_price.toFixed(2);
  row.querySelector('.item-name').style.background='var(--bg)';
  row.querySelector('.item-name').style.border='1.5px solid var(--border)';
  warnIfOutOfStock(p,row);
  recalc();
}

function getNextEmptyRow(){
  var rows=document.querySelectorAll('#items-tbody .item-row');
  for(var i=0;i<rows.length;i++){ if(!rows[i].querySelector('.item-pid').value) return rows[i]; }
  return rows[rows.length-1];
}

document.querySelectorAll('#items-tbody .item-row').forEach(wireRow);
['inv-disc','tax-pct','by-cash','by-card','by-ins','by-gift'].forEach(function(id){
  var e=$(id); if(e) e.addEventListener('input',recalc);
});

// Collection Checkbox Logic
function wireCheckboxes(){
  $('chk-cash').addEventListener('change',function(){
    if(this.checked){
      var bal=parseFloat($('balance-due').textContent)||0;
      if(bal>0) $('by-cash').value=bal.toFixed(2);
    } else $('by-cash').value='';
    recalc();
  });
  $('chk-cc').addEventListener('change',function(){
    $('cc-details').style.display=this.checked?'block':'none';
    if(this.checked){
      var bal=parseFloat($('balance-due').textContent)||0;
      if(bal>0) $('by-card').value=bal.toFixed(2);
    } else $('by-card').value='';
    recalc();
  });
  $('chk-ins').addEventListener('change',function(){
    if(this.checked){
      var bal=parseFloat($('balance-due').textContent)||0;
      if(bal>0) $('by-ins').value=bal.toFixed(2);
    } else $('by-ins').value='';
    recalc();
  });
  $('chk-gift').addEventListener('change',function(){
    if(this.checked){
      var bal=parseFloat($('balance-due').textContent)||0;
      if(bal>0) $('by-gift').value=bal.toFixed(2);
    } else $('by-gift').value='';
    recalc();
  });
}
wireCheckboxes();

/* ── Barcode ── */
var bcTimer;
$('barcode-input').addEventListener('input',function(){
  clearTimeout(bcTimer);
  var v=this.value.trim(); if(!v) return;
  bcTimer=setTimeout(function(){
    var m=PRODUCTS.find(function(p){return (p.sku||'').toLowerCase()===v.toLowerCase()||(p.barcode||'').toLowerCase()===v.toLowerCase();});
    if(m){ fillRow(getNextEmptyRow(),m); $('barcode-input').value=''; }
  },400);
});

/* ── Customer Lookup ── */
function fillCustomer(c,rxList){
  $('customer_id').value=c.id;
  $('mobile_number').value=c.phone||'';
  setTxt('f-name',c.name); setTxt('f-dob',c.dob||'—');
  var age='—'; if(c.dob){ age=(new Date().getFullYear()-new Date(c.dob).getFullYear())+' yrs'; }
  setTxt('f-age',age); setTxt('f-address',c.address_line1||'—');
  if(rxList && rxList.length>0) fillRx(rxList[0]);
}

function fillRx(rx){
  ['sphere','cylinder','axis','add'].forEach(function(f){
    $('od_'+f).value=rx['od_'+f]||''; $('os_'+f).value=rx['os_'+f]||'';
  });
  $('od_ipd').value=rx.pd||''; $('os_ipd').value=rx.pd||'';
  $('rx-remark').value=rx.prescription_remark||'';
}

function lookupCustomer(){
  var phone=$('mobile_number').value.trim();
  openCustomerSearch(phone);
}

function openCustomerSearch(q){
  $('modal-customer-search').style.display='flex';
  $('customer-modal-search').value=q||'';
  $('customer-modal-search').focus();
  renderCustomers(q||'');
}

function renderCustomers(q){
  fetch('{{ route("customers.search") }}?q='+encodeURIComponent(q),{headers:{'Accept':'application/json'}})
    .then(r=>r.json()).then(d=>{
      var tbody=$('customer-modal-body'); tbody.innerHTML='';
      if(d.customers && d.customers.length > 0){
        d.customers.forEach(c=>{
          var tr=document.createElement('tr');
          tr.innerHTML='<td style="padding:8px 14px;">'+c.name+'</td><td style="padding:8px 10px;">'+(c.phone||'—')+'</td><td style="padding:8px 10px;">'+c.code+'</td><td style="padding:8px 10px;"><button type="button" class="btn btn-primary btn-sm">Select</button></td>';
          tr.querySelector('button').addEventListener('click',()=>{
            // When selecting, we want full details like prescriptions
            fetch('{{ route("customers.lookup-by-phone") }}?phone='+encodeURIComponent(c.phone),{headers:{'Accept':'application/json'}})
              .then(r=>r.json()).then(d2=>{
                if(d2.found) fillCustomer(d2.customer,d2.prescriptions);
                else fillCustomer(c,[]);
                $('modal-customer-search').style.display='none';
              });
          });
          tbody.appendChild(tr);
        });
      } else {
        tbody.innerHTML='<tr><td colspan="4" style="padding:20px;text-align:center;color:var(--text-3);">No customers found. <button type="button" onclick="$(\'modal-customer-search\').style.display=\'none\';$(\'modal-new-cust\').style.display=\'flex\';" class="btn btn-ghost btn-sm" style="color:var(--c-primary);">+ Add New</button></td></tr>';
      }
    });
}

$('btn-lookup').addEventListener('click',lookupCustomer);
$('customer-modal-search').addEventListener('input',e=>renderCustomers(e.target.value));
$('close-customer-modal').addEventListener('click',()=>$('modal-customer-search').style.display='none');

/* ── Pending Orders ── */
$('btn-find-pending').addEventListener('click',function(){
  $('modal-pending').style.display='flex';
  $('pending-list').innerHTML='<div style="padding:20px;text-align:center;">Loading…</div>';
  fetch('{{ route("sales.index") }}?pos_pending=1',{headers:{'Accept':'application/json'}})
    .then(r=>r.json()).then(d=>{ pendingAll=d.sales||[]; renderPending(''); });
});

function renderPending(q){
  q=q.toLowerCase().trim();
  var matches=!q?pendingAll:pendingAll.filter(s=>(s.invoice_no+s.customer_name+s.customer_phone).toLowerCase().includes(q));
  var list=$('pending-list'); list.innerHTML='';
  matches.forEach(s=>{
    var div=document.createElement('div');
    div.style.cssText='padding:12px;border-bottom:1px solid var(--border);cursor:pointer;';
    div.innerHTML='<div style="font-weight:700;">'+s.invoice_no+' - '+s.customer_name+'</div><div style="font-size:12px;color:var(--text-3);">Bal: QR '+s.balance_amount+'</div>';
    div.addEventListener('click',()=>selectPendingOrder(s));
    list.appendChild(div);
  });
}

function selectPendingOrder(s){
  $('modal-pending').style.display='none';
  fetch('/sales/orders/'+s.id+'/load',{headers:{'Accept':'application/json'}})
    .then(r=>r.json()).then(d=>{
      // Clear all existing rows first
      document.querySelectorAll('#items-tbody .item-row').forEach(row => clearRow(row));
      
      var rows = document.querySelectorAll('#items-tbody .item-row');
      (d.items||[]).forEach((it,idx)=>{
        var row = rows[idx];
        if(!row) {
          addRow();
          row = document.querySelectorAll('#items-tbody .item-row')[idx];
        }
        // Fill row manually for pending order items
        row.querySelector('.item-pid').value = it.product_id;
        row.querySelector('.item-name').value = it.name;
        row.querySelector('.item-sku').value = it.sku || '';
        row.querySelector('.item-qty').value = it.quantity;
        row.querySelector('.item-price').value = it.unit_price.toFixed(2);
        row.querySelector('.item-disc').value = it.discount_amount.toFixed(2);
        
        // Make readonly
        row.querySelectorAll('input').forEach(el=>{
          el.readOnly=true;
          el.style.pointerEvents='none';
          el.style.background='#f8fafc';
        });
        row.querySelector('.remove-row').style.display='none';
      });

      if(d.prescription) fillRx(d.prescription);
      if(d.customer) fillCustomer(d.customer,[]);
      
      $('pos-original-id').value=s.id;
      $('pos-order-type').value='pos_delivery';
      $('pos-orig-total').value=parseFloat(s.grand_total||0).toFixed(2);
      $('pos-orig-advance').value=parseFloat(s.amount_paid||0).toFixed(2);
      
      // Show banner
      $('banner-title').textContent='Pending Order: '+s.invoice_no;
      $('banner-info').textContent=(s.customer_name||'Walk-in')+(s.customer_phone?' · 📞 '+s.customer_phone:'');
      setTxt('banner-balance','QR '+parseFloat(s.balance_amount||0).toFixed(2));
      $('pending-banner').style.display='block';

      setTxt('adv-order-total','QR '+s.grand_total.toFixed(2));
      setTxt('adv-paid','QR '+s.amount_paid.toFixed(2));
      setTxt('adv-bal','QR '+s.balance_amount.toFixed(2));
      $('pos-advance-info').style.display='block';

      // Disable discount/tax edits for pending orders (use original totals)
      $('inv-disc').value = '0';
      $('tax-pct').value = '0';
      $('inv-disc').readOnly = true;
      $('tax-pct').readOnly = true;
      $('inv-disc').style.pointerEvents = 'none';
      $('tax-pct').style.pointerEvents = 'none';

      // Clear payment inputs so Balance Due shows remaining (not forced to 0)
      ['chk-cash','chk-cc','chk-ins','chk-gift'].forEach(function(id){ $(id).checked = false; });
      ['by-cash','by-card','by-ins','by-gift'].forEach(function(id){ $(id).value = ''; });
      recalc();
    });
}

function addRow(){
  var tbody=$('items-tbody');
  var idx=tbody.querySelectorAll('.item-row').length;
  var tr=document.createElement('tr');
  tr.className='item-row';
  tr.style.cssText='border-bottom:1px solid var(--border);height:36px;';
  tr.innerHTML=
    '<td style="padding:4px 10px;text-align:center;color:var(--text-3);" class="s-no">'+(idx+1)+'</td>'+
    '<td style="padding:3px 4px;"><div style="display:flex;align-items:center;gap:4px;"><input type="hidden" name="items['+idx+'][product_id]" class="item-pid" value=""><input type="text" class="item-name" style="flex:1;background:transparent;border:none;border-radius:4px;padding:4px 6px;font-size:12px;outline:none;cursor:pointer;" readonly></div></td>'+
    '<td style="padding:3px 4px;"><input type="text" class="item-sku" readonly style="width:100%;background:transparent;border:none;font-size:11px;font-family:monospace;color:var(--text-3);outline:none;"></td>'+
    '<td style="padding:3px 4px;"><input type="number" name="items['+idx+'][quantity]" class="item-qty" min="1" style="width:100%;background:transparent;border:none;font-size:12px;text-align:right;outline:none;"></td>'+
    '<td style="padding:3px 4px;"><input type="number" step="0.01" name="items['+idx+'][unit_price]" class="item-price" style="width:100%;background:transparent;border:none;font-size:12px;text-align:right;outline:none;"></td>'+
    '<td style="padding:3px 2px;"><div style="display:flex;gap:2px;align-items:center;"><input type="number" step="0.01" class="item-disc-pct" placeholder="%" style="width:45px;background:transparent;border:none;font-size:11px;text-align:right;outline:none;"><span style="font-size:10px;color:var(--text-3);">%</span><input type="number" step="0.01" name="items['+idx+'][discount_amount]" class="item-disc" value="0" style="width:55px;background:transparent;border:none;font-size:11px;text-align:right;outline:none;"></div></td>'+
    '<td style="padding:4px 10px;text-align:right;font-weight:700;color:var(--text-1);"><span class="line-total"></span></td>'+
    '<td style="padding:3px 4px;text-align:center;"><button type="button" class="remove-row" style="color:var(--c-red);font-size:16px;cursor:pointer;background:none;border:none;line-height:1;display:none;">×</button></td>';
  tbody.appendChild(tr);
  wireRow(tr);
}

$('add-row').addEventListener('click',addRow);

$('btn-clear-pending').addEventListener('click',()=>window.location.reload());
$('pending-search').addEventListener('input',e=>renderPending(e.target.value));
$('close-pending').addEventListener('click',()=>$('modal-pending').style.display='none');

/* ── Item Search ── */
function openItemSearch(){ $('modal-item-search').style.display='flex'; $('item-modal-search').value=''; $('item-modal-search').focus(); renderItems(''); }
function renderItems(q){
  q=q.toLowerCase().trim();
  var matches=!q?PRODUCTS.slice(0,20):PRODUCTS.filter(p=>(p.name+p.sku).toLowerCase().includes(q));
  var tbody=$('item-modal-body'); tbody.innerHTML='';
  matches.forEach(p=>{
    var tr=document.createElement('tr');
    tr.innerHTML='<td style="padding:8px 14px;">'+p.name+'</td><td style="padding:8px 10px;">'+p.sku+'</td><td style="padding:8px 10px;text-align:right;">'+p.selling_price.toFixed(2)+'</td><td style="padding:8px 10px;"><button type="button" class="btn btn-primary btn-sm">Select</button></td>';
    tr.querySelector('button').addEventListener('click',()=>{ fillRow(selectedRow||getNextEmptyRow(),p); $('modal-item-search').style.display='none'; });
    tbody.appendChild(tr);
  });
}
$('btn-item-search').addEventListener('click',()=>openItemSearch());
$('item-modal-search').addEventListener('input',e=>renderItems(e.target.value));
$('close-item-modal').addEventListener('click',()=>$('modal-item-search').style.display='none');

/* ── Form Submit ── */
$('pos-form').addEventListener('submit',function(e){
  e.preventDefault();
  
  var hasItem=false;
  var newIdx=0;
  document.querySelectorAll('#items-tbody .item-row').forEach(function(row){
    var pid=row.querySelector('.item-pid');
    if(!pid||!pid.value){
      row.querySelectorAll('[name]').forEach(function(el){ el.removeAttribute('name'); });
      return;
    }
    // Fixed: Correctly target names containing items[...][...]
    ['product_id','quantity','unit_price','discount_amount'].forEach(function(field){
      var el=row.querySelector('[name*="['+field+']"]') || row.querySelector('.item-'+(field==='product_id'?'pid':(field==='unit_price'?'price':(field==='discount_amount'?'disc':field))));
      if(el) el.name='items['+newIdx+']['+field+']';
    });
    newIdx++;
    hasItem=true;
  });

  if(!hasItem){ alert('Please add at least one item.'); return; }

  var bal=parseFloat($('balance-due').textContent)||0;
  if(bal>0.01){ alert('Full payment required. Balance: '+bal.toFixed(2)); return; }

  var btn=$('pos-submit-btn'); btn.disabled=true; btn.textContent='Saving...';
  var fd=new FormData(this);
  fetch(this.action,{method:'POST',body:fd,headers:{'Accept':'application/json'}})
    .then(function(r){ return r.json(); }).then(function(d){
      if(d.success){
        if(d.print_url){ var w=window.open(d.print_url,'_blank'); if(w)w.focus(); }
        if(d.whatsapp_url){
          var sendWa = confirm('Invoice saved. Send this invoice via WhatsApp now?');
          if(sendWa){ window.open(d.whatsapp_url,'_blank'); }
        }
        if(d.print_url){ setTimeout(function(){window.location.reload();},1000); }
        else window.location.reload();
      } else { 
        alert('Error: ' + (d.message || 'Validation failed. Please check items.')); 
        btn.disabled=false; btn.textContent='✓ Complete Sale'; 
      }
    }).catch(function(err){
      console.error(err);
      alert('An unexpected error occurred.');
      btn.disabled=false; btn.textContent='✓ Complete Sale';
    });
});

/* ── Keyboard Navigation ── */
document.addEventListener('keydown', function(e) {
  if (e.key === 'Enter') {
    var target = e.target;
    if (target.tagName === 'INPUT' && (target.classList.contains('item-qty') || target.classList.contains('item-price') || target.classList.contains('item-disc'))) {
      e.preventDefault();
      var row = target.closest('.item-row');
      var inputs = Array.from(row.querySelectorAll('input:not([readonly]):not([type="hidden"])'));
      var idx = inputs.indexOf(target);
      if (idx > -1 && idx < inputs.length - 1) {
        inputs[idx + 1].focus();
      } else {
        // Next row first focusable input
        var nextRow = row.nextElementSibling;
        if (nextRow && nextRow.classList.contains('item-row')) {
          var nextInputs = nextRow.querySelectorAll('input:not([readonly]):not([type="hidden"])');
          if (nextInputs.length > 0) nextInputs[0].focus();
        }
      }
    }
  }
});

$('btn-toggle-rx').addEventListener('click',function(){ var b=$('rx-body'); b.style.display=b.style.display==='none'?'':'none'; this.textContent=b.style.display==='none'?'▼ Show':'▲ Hide'; });
$('btn-new-cust').addEventListener('click',()=>{$('nc-phone').value=$('mobile_number').value;$('modal-new-cust').style.display='flex';});
$('close-new-cust').addEventListener('click',()=>$('modal-new-cust').style.display='none');
$('cancel-new-cust').addEventListener('click',()=>$('modal-new-cust').style.display='none');

recalc();
})();
</script>
@endpush
@endsection
