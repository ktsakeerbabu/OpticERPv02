@extends('layouts.app')
@section('title','Create Sales Order')

@section('content')
<form method="post" action="{{ route('sales.orders.store') }}" id="sale-form">
@csrf
<input type="hidden" name="order_type" value="sales_order">

{{-- ══ TOP TOOLBAR (matching Al Dar reference) ══ --}}
<div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:8px 14px;margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
  <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
    <a href="{{ route('sales.index') }}" class="btn btn-ghost btn-sm">◀ Previous</a>
    <a href="{{ route('sales.orders.create') }}" class="btn btn-ghost btn-sm">▶ Next</a>
    <button type="button" onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
    <button type="button" class="btn btn-ghost btn-sm" style="color:var(--c-red);">✕ Cancel Order</button>
    <button type="button" id="btn-delete-invoice" class="btn btn-ghost btn-sm" style="color:#fff;background:var(--c-red);border-color:var(--c-red);">🗑 Delete Invoice</button>
    <a href="{{ route('sales.history') }}" class="btn btn-ghost btn-sm">🔍 Find</a>
    <button type="button" id="btn-history" class="btn btn-ghost btn-sm">📋 History</button>
    <button type="button" id="btn-add-rx" class="btn btn-ghost btn-sm" style="color:var(--c-teal);">👁 Prescription</button>
    <a href="{{ route('sales.orders.create') }}" class="btn btn-ghost btn-sm">🔄 Refresh</a>
  </div>
  <div style="display:flex;align-items:center;gap:10px;">
    <span style="font-size:12px;color:var(--text-3);">
      Location: <strong>{{ auth()->user()?->name ?? 'Q2 QATAR2' }}</strong> &nbsp;|&nbsp;
      Counter: <strong>01</strong>
    </span>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 280px;gap:12px;align-items:start;" class="so-layout">

{{-- ══ LEFT MAIN ══ --}}
<div style="display:flex;flex-direction:column;gap:10px;">

  {{-- ROW 1: Customer Info + Order Info --}}
  <div style="display:grid;grid-template-columns:1fr auto;gap:10px;">

    {{-- Customer Info Box --}}
    <div class="card card-pad" style="padding:12px;">
      <div style="font-size:11px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;padding-bottom:6px;border-bottom:1px solid var(--border);">Customer Info</div>
      <input type="hidden" name="customer_id" id="customer_id">

      <div style="display:grid;grid-template-columns:auto 1fr auto;gap:6px;align-items:center;margin-bottom:6px;">
        <label style="font-size:11px;font-weight:600;color:var(--text-2);white-space:nowrap;">Tel/Mob. No</label>
        <div style="display:flex;gap:4px;">
          <input type="text" id="mobile_number" placeholder="Enter mobile…"
            style="flex:1;min-width:0;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 8px;font-size:13px;outline:none;"
            onfocus="this.style.borderColor='var(--border-focus)'" onblur="this.style.borderColor='var(--border)'">
          <button type="button" id="btn-lookup" style="padding:5px 10px;background:var(--c-primary);color:#fff;border:none;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;white-space:nowrap;">Find</button>
          <button type="button" id="btn-new-cust" style="padding:5px 10px;background:var(--bg);color:var(--text-2);border:1.5px solid var(--border);border-radius:6px;font-size:11px;cursor:pointer;white-space:nowrap;">+ New</button>
        </div>
        <div id="f-age-box" style="display:flex;align-items:center;gap:6px;">
          <label style="font-size:11px;font-weight:600;color:var(--text-2);">Age:</label>
          <div id="f-age" style="font-size:12px;padding:5px 6px;background:var(--bg);border-radius:4px;text-align:center;">—</div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:auto 1fr;gap:6px;align-items:center;row-gap:5px;">

        <label style="font-size:11px;font-weight:600;color:var(--text-2);">Name</label>
        <div id="f-name" style="font-size:13px;font-weight:600;padding:4px 8px;background:var(--c-primary-l);border-radius:4px;color:var(--c-primary-d);">—</div>

        <label style="font-size:11px;font-weight:600;color:var(--text-2);">Address</label>
        <div id="f-address" style="font-size:12px;padding:4px 8px;background:var(--bg);border-radius:4px;">—</div>

        <label style="font-size:11px;font-weight:600;color:var(--text-2);">Email</label>
        <div id="f-email" style="font-size:12px;padding:4px 8px;background:var(--bg);border-radius:4px;">—</div>

        <label style="font-size:11px;font-weight:600;color:var(--text-2);">Remarks</label>
        <input type="text" name="remarks" id="f-remarks" style="font-size:12px;padding:4px 8px;background:var(--bg);border:1.5px solid var(--border);border-radius:4px;outline:none;" onfocus="this.style.borderColor='var(--border-focus)'" onblur="this.style.borderColor='var(--border)'">
      </div>

      {{-- Job Status --}}
      <div style="margin-top:8px;display:flex;align-items:center;gap:8px;">
        <label style="font-size:11px;font-weight:700;color:var(--c-orange);">Job Status:</label>
        <select name="job_status" style="background:var(--c-orange-l);border:1.5px solid var(--c-orange);border-radius:6px;padding:4px 10px;font-size:12px;font-weight:600;color:var(--c-orange);outline:none;">
          <option value="received">Received</option>
          <option value="processing">Processing</option>
          <option value="lens_ordered">Lens Ordered</option>
          <option value="frame_ordered">Frame Ordered</option>
          <option value="ready">Ready</option>
          <option value="delivered">Delivered</option>
        </select>
      </div>
    </div>

    {{-- Order Info Box (right side like the reference) --}}
    <div class="card card-pad" style="padding:12px;min-width:270px;">
      <div style="display:grid;grid-template-columns:auto 1fr;gap:5px;align-items:center;row-gap:6px;font-size:12px;">
        <label style="font-weight:600;color:var(--text-2);white-space:nowrap;">Order No.</label>
        <div style="background:var(--c-primary-l);border:1.5px solid var(--c-primary);border-radius:6px;padding:4px 12px;font-family:var(--font-display);font-size:16px;font-weight:700;color:var(--c-primary-d);text-align:right;">AUTO</div>

        <label style="font-weight:600;color:var(--text-2);white-space:nowrap;">Order Date</label>
        <input type="date" name="invoice_date" value="{{ date('Y-m-d') }}"
          style="background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;outline:none;">

        <label style="font-weight:600;color:var(--text-2);white-space:nowrap;">Delivery Dt.</label>
        <input type="date" name="delivery_date"
          style="background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;outline:none;">

        <label style="font-weight:600;color:var(--text-2);white-space:nowrap;">Sales Person *</label>
        <select name="employee_id" id="sel-salesperson" required
          style="background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;outline:none;">
          <option value="">Select…</option>
          @foreach($salesPersons as $sp)
          <option value="{{ $sp->id }}">{{ $sp->name }}</option>
          @endforeach
        </select>

        <label style="font-weight:600;color:var(--text-2);white-space:nowrap;">Technician</label>
        <select name="technician_id"
          style="background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;outline:none;">
          <option value="">Select…</option>
          @foreach($technicians as $t)
          <option value="{{ $t->id }}">{{ $t->name }}</option>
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

  {{-- Prescription History row (below customer / before items) --}}
  <div class="card card-pad" id="rx-panel" style="padding:10px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;flex-wrap:wrap;">
      <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);">👁 Prescription</span>
      <select id="rx-history-select" style="background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 10px;font-size:12px;outline:none;flex:1;max-width:280px;">
        <option value="">— Select Prescription History —</option>
      </select>
      <input type="text" name="prescribed_by" id="rx-doctor-name" value="{{ old('prescribed_by') }}" placeholder="Optometrist Name (manual)"
        style="background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 10px;font-size:12px;outline:none;max-width:240px;">
      <input type="hidden" name="prescription_id" id="prescription_id">
      <span id="rx-autofill-label" style="font-size:11px;color:var(--c-teal);font-weight:600;"></span>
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
        <label style="font-size:11px;font-weight:700;color:var(--text-3);text-transform:uppercase;white-space:nowrap;">Remark</label>
        <input type="text" name="prescription_remark" id="rx-remark" placeholder="Enter prescription remark…"
          style="flex:1;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;outline:none;"
          onfocus="this.style.borderColor='var(--border-focus)'" onblur="this.style.borderColor='var(--border)'">
      </div>
    </div>
  </div>

  {{-- ══ ITEM ENTRY TABLE (exact match to reference) ══ --}}
  <div class="card" style="overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;border-bottom:1px solid var(--border);background:var(--bg);">
      <div style="display:flex;gap:6px;align-items:center;">
        <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);">Item Entry</span>
        <button type="button" id="btn-item-search" class="btn btn-primary btn-sm" style="padding:4px 12px;font-size:11px;">🔍 Search / Barcode</button>
      </div>
      <button type="button" id="add-row" class="btn btn-ghost btn-sm" style="font-size:11px;">+ Add Row</button>
    </div>

    {{-- Barcode scan input --}}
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
          @for($r=0;$r<12;$r++)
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

  {{-- Totals box (exactly like reference) --}}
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
        <span style="color:var(--text-2);">Sub Total</span>
        <span id="sub-total" style="font-weight:700;">0.00</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Discount</span>
        <input type="number" step="0.01" name="invoice_discount" id="inv-disc" value="0"
          style="width:90px;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;text-align:right;outline:none;"
          onfocus="this.style.borderColor='var(--border-focus)'" onblur="this.style.borderColor='var(--border)'">
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Total Tax</span>
        <input type="number" step="0.01" name="tax_percent" id="tax-pct" value="0"
          style="width:60px;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 6px;font-size:12px;text-align:right;outline:none;"
          onfocus="this.style.borderColor='var(--border-focus)'" onblur="this.style.borderColor='var(--border)'">
        <span id="tax-amount" style="font-size:12px;color:var(--text-2);">0.00</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Other Tax (%)</span>
        <input type="number" step="0.01" name="other_tax_percent" id="other-tax-pct" value="0"
          style="width:50px;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:4px 6px;font-size:12px;text-align:right;outline:none;">
      </div>
      <div class="divider" style="margin:2px 0;"></div>
      {{-- Grand Total highlight box --}}
      <div style="display:flex;justify-content:space-between;align-items:center;background:var(--c-primary);border-radius:var(--radius-md);padding:10px 12px;">
        <span style="font-family:var(--font-display);font-size:16px;font-weight:800;color:#fff;">Total</span>
        <span style="font-size:10px;color:rgba(255,255,255,.7);font-weight:600;">QAR</span>
        <span id="final-total" style="font-family:var(--font-display);font-size:24px;font-weight:800;color:#fff;">0.00</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;background:var(--c-red-l);border-radius:var(--radius-md);padding:8px 12px;">
        <span style="font-size:13px;font-weight:700;color:var(--c-red);">Balance Due</span>
        <span id="balance-due" style="font-family:var(--font-display);font-size:18px;font-weight:800;color:var(--c-red);">0.00</span>
      </div>
    </div>
  </div>

  {{-- Collection / Payment --}}
  <div class="card card-pad" style="padding:12px;">
    <div style="font-size:11px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid var(--border);">Collection Info</div>
    <div style="display:flex;flex-direction:column;gap:7px;font-size:12px;">

      <div style="display:flex;align-items:center;gap:6px;">
        <input type="checkbox" id="chk-cash" class="pay-chk" style="width:14px;height:14px;accent-color:var(--c-primary);">
        <label for="chk-cash" style="font-weight:600;color:var(--text-2);min-width:70px;">By Cash</label>
        <input type="number" step="0.01" name="by_cash" id="by-cash" value="" placeholder="0.00"
          style="flex:1;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;text-align:right;outline:none;">
      </div>

      <div style="display:flex;flex-direction:column;gap:4px;">
        <div style="display:flex;align-items:center;gap:6px;">
          <input type="checkbox" id="chk-cc" class="pay-chk" style="width:14px;height:14px;accent-color:var(--c-primary);">
          <label for="chk-cc" style="font-weight:600;color:var(--text-2);min-width:70px;">By Credit Card</label>
          <input type="number" step="0.01" name="by_card" id="by-card" value="" placeholder="0.00"
            style="flex:1;background:var(--bg);border:1.5px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;text-align:right;outline:none;">
        </div>
        <div id="cc-details" style="display:none;margin-left:24px;display:none;">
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

  {{-- New Action Buttons Section --}}
  <div class="card card-pad" style="padding:12px;">
    <div style="display:flex;flex-direction:column;gap:8px;">
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-size:15px;font-weight:700;">💾 Save Order</button>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
        <button type="submit" name="save_new" value="1" class="btn btn-ghost" style="background:var(--c-teal-l);border-color:var(--c-teal);color:var(--c-teal);font-weight:600;">💾 Save &amp; New</button>
        <a href="{{ route('sales.index') }}" class="btn btn-red" style="font-weight:600;justify-content:center;">✕ Exit</a>
      </div>
    </div>
  </div>

  {{-- Total Qty footer --}}
  <div style="text-align:right;font-size:11px;color:var(--text-3);">Total Qty: <strong id="footer-qty">0</strong></div>

</div>{{-- end right --}}
</div>{{-- end grid --}}
</form>

{{-- ════════ ITEM SEARCH MODAL ════════ --}}
<div id="modal-item-search" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:500;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
  <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:680px;max-height:85vh;display:flex;flex-direction:column;overflow:hidden;">
    <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
      <div style="font-family:var(--font-display);font-size:15px;font-weight:700;">🔍 Select Item</div>
      <button id="close-item-modal" style="width:30px;height:30px;border-radius:50%;background:var(--bg);border:none;cursor:pointer;font-size:18px;color:var(--text-2);">×</button>
    </div>
    <div style="padding:12px 18px;border-bottom:1px solid var(--border);">
      <input type="text" id="item-modal-search" placeholder="Search by name, SKU, barcode…"
        style="width:100%;background:var(--bg);border:2px solid var(--border);border-radius:var(--radius-md);padding:10px 14px;font-size:14px;outline:none;font-family:inherit;"
        onfocus="this.style.borderColor='var(--border-focus)'" onblur="this.style.borderColor='var(--border)'">
    </div>
    <div style="overflow-y:auto;flex:1;">
      <table style="width:100%;border-collapse:collapse;font-size:12px;" id="item-modal-table">
        <thead style="position:sticky;top:0;background:var(--bg);z-index:1;">
          <tr>
            <th style="padding:8px 14px;text-align:left;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Item Name</th>
            <th style="padding:8px 10px;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">SKU</th>
            <th style="padding:8px 10px;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Type</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Stock</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Price</th>
            <th style="padding:8px 10px;border-bottom:2px solid var(--border);"></th>
          </tr>
        </thead>
        <tbody id="item-modal-body">
          <tr><td colspan="6" style="padding:20px;text-align:center;color:var(--text-3);">Type to search products…</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- ════════ CUSTOMER HISTORY MODAL ════════ --}}
<div id="modal-history" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:500;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
  <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:800px;max-height:85vh;display:flex;flex-direction:column;overflow:hidden;">
    <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
      <div style="font-family:var(--font-display);font-size:15px;font-weight:700;">📋 Customer History</div>
      <button id="close-history" style="width:30px;height:30px;border-radius:50%;background:var(--bg);border:none;cursor:pointer;font-size:18px;color:var(--text-2);">×</button>
    </div>
    <div id="history-modal-body" style="overflow-y:auto;flex:1;"></div>
  </div>
</div>

{{-- ════════ RX HISTORY MODAL ════════ --}}
<div id="modal-rx" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:500;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
  <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:800px;max-height:85vh;display:flex;flex-direction:column;overflow:hidden;">
    <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
      <div style="font-family:var(--font-display);font-size:15px;font-weight:700;">👁 Prescription History</div>
      <button id="close-rx" style="width:30px;height:30px;border-radius:50%;background:var(--bg);border:none;cursor:pointer;font-size:18px;color:var(--text-2);">×</button>
    </div>
    <div id="rx-modal-body" style="overflow-y:auto;flex:1;"></div>
  </div>
</div>

{{-- ════════ NEW CUSTOMER MODAL ════════ --}}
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
      <div class="input-group">
        <div class="field"><label>Date of Birth</label><input type="date" name="dob"></div>
        <div class="field"><label>Gender</label><select name="gender"><option value="">Select</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></div>
      </div>
      <div class="field"><label>Address</label><input type="text" name="address_line1"></div>
      <div class="field"><label>Email</label><input type="email" name="email"></div>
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
.item-row:hover{background:var(--bg);}
.item-row td input:focus{border-color:var(--border-focus) !important;background:var(--surface) !important;border:1.5px solid var(--border-focus) !important;border-radius:4px;}
</style>
@endpush

@push('scripts')
<script>
/* ── Prescription Utility ── */
window.useRx = function(rx) {
  $('od_sphere').value = rx.od_sphere || '';
  $('od_cylinder').value = rx.od_cylinder || '';
  $('od_axis').value = rx.od_axis || '';
  $('od_add').value = rx.od_add || '';
  $('os_sphere').value = rx.os_sphere || '';
  $('os_cylinder').value = rx.os_cylinder || '';
  $('os_axis').value = rx.os_axis || '';
  $('os_add').value = rx.os_add || '';
  $('od_ipd').value = rx.pd || '';
  $('os_ipd').value = rx.pd || '';
  $('prescription_id').value = rx.id;
  $('rx-remark').value = rx.remarks || '';
  $('rx-autofill-label').textContent = 'Autofilled from ' + rx.prescribed_at;
  $('modal-rx').style.display = 'none';
};

(function(){
'use strict';

/* ── Data ── */
var PRODUCTS = {!! json_encode($products->map(fn($p)=>[
  'id'=>$p->id,'name'=>$p->name,'sku'=>$p->sku,'barcode'=>$p->barcode,
  'type'=>$p->type,'category'=>$p->category?->name,'brand'=>$p->brand?->name,
  'selling_price'=>(float)$p->selling_price,'purchase_price'=>(float)$p->purchase_price,
  'stocks'=>$p->stocks->mapWithKeys(fn($s)=>[(string)$s->branch_id=>(int)$s->quantity])->all(),
])->values()) !!};

var currentRxList = [];
var selectedRow   = null; // which row we're filling

/* ── Helpers ── */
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

/* ── Enter Key Navigation ── */
document.getElementById('sale-form').addEventListener('keydown', function(e) {
  if (e.key === 'Enter') {
    // Only move if not a button/textarea or other special case
    if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT') {
      // Don't submit the form
      e.preventDefault();
      
      // Get all focusable elements
      var focusables = Array.from(this.querySelectorAll('input:not([type="hidden"]):not([disabled]):not([readonly]), select:not([disabled]), button:not([disabled])'));
      var index = focusables.indexOf(e.target);
      
      if (index > -1 && index < focusables.length - 1) {
        // Move to the next one
        focusables[index + 1].focus();
        if (focusables[index + 1].tagName === 'INPUT') focusables[index + 1].select();
      }
    }
  }
});

/* ── Totals ── */
function recalc(){
  var qty=0,gross=0,itemDisc=0,sub=0;
  document.querySelectorAll('#items-tbody .item-row').forEach(function(row){
    var pidEl=row.querySelector('.item-pid');
    if(!pidEl||!pidEl.value) return;
    var q  =parseFloat(row.querySelector('.item-qty')?.value)||0;
    var p  =parseFloat(row.querySelector('.item-price')?.value)||0;
    var d  =parseFloat(row.querySelector('.item-disc')?.value)||0;
    var lg =q*p, ln=Math.max(0,lg-d);
    qty+=q; gross+=lg; itemDisc+=d; sub+=ln;
    var lt=row.querySelector('.line-total');
    if(lt) lt.textContent=ln.toFixed(2);
    var rm=row.querySelector('.remove-row');
    if(rm) rm.style.display=pidEl.value?'':'none';
  });
  setTxt('total-qty',qty); setTxt('footer-qty',qty);
  setTxt('gross-amount',gross.toFixed(2));
  setTxt('item-disc',itemDisc.toFixed(2));
  setTxt('sub-total',sub.toFixed(2));

  var invD = getNum('inv-disc');
  var taxP = getNum('tax-pct');
  var oTaxP= getNum('other-tax-pct');
  var taxable = Math.max(0,sub-invD);
  var taxAmt  = taxable*taxP/100;
  var oTaxAmt = taxable*oTaxP/100;
  var grand   = Math.max(0,taxable+taxAmt+oTaxAmt);
  setTxt('tax-amount',taxAmt.toFixed(2));
  setTxt('final-total',grand.toFixed(2));

  // Payment totals
  var paid = ['by-cash','by-card','by-ins','by-gift'].reduce(function(s,id){
    return s + (parseFloat($(id)?.value)||0);
  },0);
  setTxt('total-paid',paid.toFixed(2));
  var bal = Math.max(0,grand-paid);
  setTxt('balance-due',bal.toFixed(2));
}

/* ── Wire rows ── */
function wireRow(row){
  ['item-qty','item-price','item-disc','item-disc-pct'].forEach(function(cls){
    var el=row.querySelector('.'+cls);
    if(el){
      if(cls==='item-disc-pct'){
        el.addEventListener('input',function(){
          var pct=parseFloat(this.value)||0;
          var priceEl=row.querySelector('.item-price');
          var qtyEl=row.querySelector('.item-qty');
          var discEl=row.querySelector('.item-disc');
          if(priceEl&&qtyEl&&discEl){
            var lineGross=(parseFloat(qtyEl.value)||0)*(parseFloat(priceEl.value)||0);
            discEl.value=(lineGross*pct/100).toFixed(2);
          }
          recalc();
        });
      } else if(cls==='item-disc'){
        el.addEventListener('input',function(){
          var pctEl=row.querySelector('.item-disc-pct');
          if(pctEl) pctEl.value='';
          recalc();
        });
      } else {
        el.addEventListener('input',recalc);
        if(cls==='item-qty') el.addEventListener('change',function(){
          var product=PRODUCTS.find(function(p){return String(p.id)===String(row.querySelector('.item-pid')?.value);});
          if(product) warnIfOutOfStock(product,row);
        });
      }
      el.addEventListener('focus',function(){ row.style.background='var(--c-primary-l)'; });
      el.addEventListener('blur', function(){ row.style.background=''; });
    }
  });
  var nm=row.querySelector('.item-name');
  if(nm){ nm.addEventListener('click',function(){ selectedRow=row; openItemSearch(); }); }
  var rm=row.querySelector('.remove-row');
  if(rm){ rm.addEventListener('click',function(){ clearRow(row); recalc(); }); }
}

function clearRow(row){
  row.querySelector('.item-pid').value='';
  row.querySelector('.item-name').value='';
  row.querySelector('.item-sku').value='';
  var qq=row.querySelector('.item-qty'); if(qq) qq.value='';
  var pp=row.querySelector('.item-price'); if(pp) pp.value='';
  var dd=row.querySelector('.item-disc'); if(dd) dd.value='0';
  var lt=row.querySelector('.line-total'); if(lt) lt.textContent='';
  var rm=row.querySelector('.remove-row'); if(rm) rm.style.display='none';
}

function fillRow(row, product){
  row.querySelector('.item-pid').value   = product.id;
  row.querySelector('.item-name').value  = product.name;
  row.querySelector('.item-sku').value   = product.sku||'';
  var qq=row.querySelector('.item-qty');   if(qq&&!qq.value) qq.value=1;
  var pp=row.querySelector('.item-price'); if(pp) pp.value=product.selling_price.toFixed(2);
  var dd=row.querySelector('.item-disc');  if(dd&&!dd.value) dd.value='0';
  var rm=row.querySelector('.remove-row'); if(rm) rm.style.display='';
  row.querySelector('.item-name').style.background='var(--bg)';
  row.querySelector('.item-name').style.border='1.5px solid var(--border)';
  warnIfOutOfStock(product,row);
  recalc();
}

function getNextEmptyRow(){
  var rows=document.querySelectorAll('#items-tbody .item-row');
  for(var i=0;i<rows.length;i++){
    var pid=rows[i].querySelector('.item-pid');
    if(pid&&!pid.value) return rows[i];
  }
  return rows[rows.length-1];
}

document.querySelectorAll('#items-tbody .item-row').forEach(wireRow);
['inv-disc','tax-pct','other-tax-pct','by-cash','by-card','by-ins','by-gift'].forEach(function(id){
  var e=$(id); if(e) e.addEventListener('input',recalc);
});

/* ── Credit Card toggle ── */
var chkCC=$('chk-cc');
if(chkCC){
  chkCC.addEventListener('change',function(){
    var det=$('cc-details');
    if(det) det.style.display=this.checked?'block':'none';
    var inp=$('by-card');
    if(inp&&!this.checked) inp.value='';
    if(inp&&this.checked&&!inp.value) inp.focus();
    recalc();
  });
}

/* ── Delete Invoice ── */
var btnDel=$('btn-delete-invoice');
if(btnDel){
  btnDel.addEventListener('click',function(){
    if(!confirm('Are you sure you want to delete this invoice? This action cannot be undone.')) return;
    // For new unsaved invoices, just reset the form
    var form=$('sale-form');
    if(form) form.reset();
    // Clear all item rows
    document.querySelectorAll('#items-tbody .item-row').forEach(function(row){ clearRow(row); });
    recalc();
    alert('Invoice cleared.');
  });
}

/* ── Barcode input ── */
var bcTimer;
$('barcode-input').addEventListener('input',function(){
  clearTimeout(bcTimer);
  var v=this.value.trim();
  if(!v) return;
  bcTimer=setTimeout(function(){
    var match=PRODUCTS.find(function(p){
      return (p.sku||'').toLowerCase()===v.toLowerCase()||(p.barcode||'').toLowerCase()===v.toLowerCase();
    });
    if(match){
      var row=getNextEmptyRow();
      fillRow(row,match);
      $('barcode-input').value='';
    }
  },400);
});
$('barcode-input').addEventListener('keydown',function(e){
  if(e.key==='Enter'){
    e.preventDefault();
    var v=this.value.trim();
    var match=PRODUCTS.find(function(p){
      return (p.sku||'').toLowerCase()===v.toLowerCase()||(p.barcode||'').toLowerCase()===v.toLowerCase()||(p.name||'').toLowerCase()===v.toLowerCase();
    });
    if(match){ fillRow(getNextEmptyRow(),match); this.value=''; }
    else{ selectedRow=getNextEmptyRow(); openItemSearch(); $('item-modal-search').value=v; renderItemResults(v); }
  }
});

/* ── Item Search Modal ── */
function openItemSearch(){
  var modal=$('modal-item-search');
  modal.style.display='flex';
  $('item-modal-search').value='';
  $('item-modal-search').focus();
  renderItemResults('');
}

function renderItemResults(q){
  q=(q||'').toLowerCase().trim();
  var matches=!q?PRODUCTS.slice(0,40):PRODUCTS.filter(function(p){
    return p.name.toLowerCase().includes(q)||(p.sku||'').toLowerCase().includes(q)||(p.barcode||'').toLowerCase().includes(q)||(p.brand||'').toLowerCase().includes(q);
  }).slice(0,40);
  var tbody=$('item-modal-body');
  tbody.innerHTML='';
  if(!matches.length){
    tbody.innerHTML='<tr><td colspan="6" style="padding:20px;text-align:center;color:var(--text-3);">No products found</td></tr>';
    return;
  }
  matches.forEach(function(p){
    var tr=document.createElement('tr');
    tr.style.cssText='border-bottom:1px solid var(--border);cursor:pointer;transition:background .1s;';
    tr.innerHTML=
      '<td style="padding:9px 14px;font-weight:600;">'+p.name+'<div style="font-size:10px;color:var(--text-3);">'+(p.brand||'')+(p.category?' · '+p.category:'')+'</div></td>'+
      '<td style="padding:9px 10px;font-family:monospace;font-size:11px;color:var(--text-3);">'+(p.sku||'')+'</td>'+
      '<td style="padding:9px 10px;"><span style="background:var(--bg);border-radius:4px;padding:2px 6px;font-size:10px;font-weight:600;">'+(p.type||'').replace('_',' ')+'</span></td>'+
      '<td style="padding:9px 10px;text-align:right;font-weight:600;">—</td>'+
      '<td style="padding:9px 10px;text-align:right;font-family:var(--font-display);font-weight:700;color:var(--c-primary-d);">'+p.selling_price.toFixed(2)+'</td>'+
      '<td style="padding:9px 10px;"><button type="button" style="padding:4px 12px;background:var(--c-primary);color:#fff;border:none;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;">Select</button></td>';
    tr.addEventListener('mouseenter',function(){this.style.background='var(--c-primary-l)';});
    tr.addEventListener('mouseleave',function(){this.style.background='';});
    tr.querySelector('button').addEventListener('click',function(){
      var row=selectedRow||getNextEmptyRow();
      fillRow(row,p);
      $('modal-item-search').style.display='none';
      selectedRow=null;
    });
    tbody.appendChild(tr);
  });
}

$('btn-item-search').addEventListener('click',function(){ selectedRow=null; openItemSearch(); });
$('close-item-modal').addEventListener('click',function(){$('modal-item-search').style.display='none';});
$('item-modal-search').addEventListener('input',function(){renderItemResults(this.value);});

/* ── History & Prescription Buttons ── */
$('btn-history').addEventListener('click', function() {
  var cid = $('customer_id').value;
  if(!cid) { alert('Please select a customer first.'); return; }
  $('history-modal-body').innerHTML = '<div style="padding:40px;text-align:center;color:var(--text-3);">Loading history...</div>';
  $('modal-history').style.display = 'flex';
  fetch(`{{ route('sales.customer-history') }}?customer_id=${cid}`)
    .then(function(r){return r.text();})
    .then(function(html){ $('history-modal-body').innerHTML = html; });
});

$('btn-add-rx').addEventListener('click', function() {
  var cid = $('customer_id').value;
  if(!cid) { alert('Please select a customer first.'); return; }
  $('rx-modal-body').innerHTML = '<div style="padding:40px;text-align:center;color:var(--text-3);">Loading Rx history...</div>';
  $('modal-rx').style.display = 'flex';
  fetch(`{{ route('sales.customer-prescriptions') }}?customer_id=${cid}`)
    .then(function(r){return r.text();})
    .then(function(html){ $('rx-modal-body').innerHTML = html; });
});

$('close-history').addEventListener('click', function(){ $('modal-history').style.display='none'; });
$('close-rx').addEventListener('click', function(){ $('modal-rx').style.display='none'; });

/* ── Customer Lookup ── */
function fillCustomer(c, rxList){
  $('customer_id').value=c.id||'';
  setText('f-name', c.name||'—');
  var bd=c.dob?new Date(c.dob):null;
  var age='—';
  if(bd){ var now=new Date(); age=(now.getFullYear()-bd.getFullYear()-(now<new Date(now.getFullYear(),bd.getMonth(),bd.getDate())?1:0))+' yrs'; }
  setText('f-age', age);
  setText('f-acno', c.code||'—');
  setText('f-address', [c.address_line1,c.city,c.country].filter(Boolean).join(', ')||'—');
  setText('f-email', c.email||'—');

  // Fill prescription dropdown
  currentRxList=rxList||[];
  var sel=$('rx-history-select');
  sel.innerHTML='<option value="">— Select Prescription History —</option>';
  rxList.forEach(function(rx){
    var opt=document.createElement('option');
    opt.value=rx.id;
    opt.textContent=rx.prescribed_at+(rx.doctor_name?' – Dr. '+rx.doctor_name:'');
    sel.appendChild(opt);
  });

  // Auto-fill latest prescription
  if(rxList.length>0){ fillRx(rxList[0]); sel.value=rxList[0].id; }
}

function setText(id,v){ var e=$(id); if(e) e.textContent=v; }

function fillRx(rx){
  $('prescription_id').value=rx.id||'';
  ['sphere','cylinder','axis','add'].forEach(function(f){
    var od=$(  'od_'+f); if(od) od.value=rx['od_'+f]||'';
    var os=$('os_'+f); if(os) os.value=rx['os_'+f]||'';
  });
  var rip=$('od_ipd'); if(rip) rip.value=rx.pd||'';
  var lip=$('os_ipd'); if(lip) lip.value=rx.pd||'';
  var doc=$('rx-doctor-name'); if(doc) doc.value=rx.doctor_name||'';
  var lr=$('rx_lens_reco'); if(lr) lr.value=rx.lens_recommendation||'';
  var lbl=$('rx-autofill-label'); if(lbl) lbl.textContent='✔ Auto-filled';
}

$('rx-history-select').addEventListener('change',function(){
  var id=parseInt(this.value);
  var rx=currentRxList.find(function(r){return r.id===id;});
  if(rx) fillRx(rx);
});

function lookupCustomer(){
  var mobile=$('mobile_number').value.trim();
  if(!mobile) return;
  fetch('{{ route("customers.lookup-by-phone") }}?phone='+encodeURIComponent(mobile),{headers:{'Accept':'application/json'}})
    .then(function(r){return r.json();})
    .then(function(d){
      if(d.found){ fillCustomer(d.customer, d.prescriptions||[]); }
      else{
        $('customer_id').value='';
        ['f-name','f-dob','f-age','f-acno','f-address','f-email'].forEach(function(id){setText(id,'—');});
        // Show new customer modal with phone pre-filled
        $('nc-phone').value=mobile;
        $('modal-new-cust').style.display='flex';
      }
    }).catch(function(){});
}

$('btn-lookup').addEventListener('click',lookupCustomer);
$('mobile_number').addEventListener('keydown',function(e){if(e.key==='Enter'){e.preventDefault();lookupCustomer();}});

/* ── New Customer Modal ── */
$('btn-new-cust').addEventListener('click',function(){
  $('nc-phone').value=$('mobile_number').value.trim();
  $('modal-new-cust').style.display='flex';
});
$('close-new-cust').addEventListener('click',function(){$('modal-new-cust').style.display='none';});
$('cancel-new-cust').addEventListener('click',function(){$('modal-new-cust').style.display='none';});
$('form-new-cust').addEventListener('submit',function(e){
  e.preventDefault();
  var fd=new FormData(this);
  fetch(this.action,{method:'POST',body:fd,headers:{'Accept':'application/json'}})
    .then(function(r){return r.json();})
    .then(function(d){
      if(d.success&&d.customer){
        fillCustomer(d.customer,[]);
        $('mobile_number').value=d.customer.phone||'';
        $('modal-new-cust').style.display='none';
      }
    }).catch(function(){});
});

/* ── Prescription toggle ── */
$('btn-toggle-rx').addEventListener('click',function(){
  var b=$('rx-body');
  var h=b.style.display==='none';
  b.style.display=h?'':'none';
  this.textContent=h?'▲ Hide':'▼ Show';
});

/* ── Payment checkboxes ── */
document.querySelectorAll('.pay-chk').forEach(function(chk){
  if(chk.id==='chk-cc') return; // handled separately above
  chk.addEventListener('change',function(){
    var inputId=this.id.replace('chk-','by-');
    var inp=$(inputId);
    if(inp){
      if(!this.checked) inp.value='';
      else if(!inp.value) inp.focus();
    }
  });
});

/* ── Form: filter out empty item rows ── */
$('sale-form').addEventListener('submit',function(e){
  var hasItem=false;
  var newIdx=0;
  document.querySelectorAll('#items-tbody .item-row').forEach(function(row){
    var pid=row.querySelector('.item-pid');
    if(!pid||!pid.value){
      // Remove name attributes so empty rows are not submitted
      row.querySelectorAll('[name]').forEach(function(el){ el.removeAttribute('name'); });
      return;
    }
    // Renumber
    ['product_id','quantity','unit_price','discount_amount'].forEach(function(field){
      var el=row.querySelector('[name*="['+field+']"]');
      if(el) el.name='items['+newIdx+']['+field+']';
    });
    newIdx++;
    hasItem=true;
  });
  if(!hasItem){ e.preventDefault(); alert('Please add at least one item.'); }
});

/* ── Init ── */
  @if(isset($selectedCustomer))
    fillCustomer({!! json_encode($selectedCustomer) !!}, {!! json_encode($selectedCustomer->prescriptions) !!});
    $('mobile_number').value = '{{ $selectedCustomer->phone }}';
  @endif

  recalc();
})();
</script>
@endpush
@endsection
