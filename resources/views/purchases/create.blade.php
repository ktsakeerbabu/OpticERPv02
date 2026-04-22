@extends('layouts.app')
@section('title', 'New Purchase')

@section('content')
<form method="post" action="{{ route('purchases.store') }}" id="purchase-form" enctype="multipart/form-data">
@csrf
<input type="hidden" name="status" id="purchase-status" value="confirmed">

{{-- ══ TOP TOOLBAR ══ --}}
<div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:8px 14px;margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
  <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
    <button type="button" class="btn btn-ghost btn-sm">◀ Previous</button>
    <button type="button" class="btn btn-ghost btn-sm">▶ Next</button>
    <button type="button" class="btn btn-ghost btn-sm" style="color:var(--c-red);">✕ Delete</button>
    <button type="button" onclick="window.print()" class="btn btn-ghost btn-sm">🖨 Print</button>
    <button type="button" id="btn-import" class="btn btn-ghost btn-sm">📊 Import</button>
    <button type="button" onclick="$('attachment-input').click()" class="btn btn-ghost btn-sm">📎 Attach</button>
    <input type="file" name="attachment" id="attachment-input" style="display:none;" onchange="updateAttachLabel(this)">
    <button type="button" id="btn-find" class="btn btn-ghost btn-sm">🔍 Find</button>
    <button type="button" class="btn btn-ghost btn-sm">🏷️ Barcode Print</button>
    <button type="button" class="btn btn-ghost btn-sm">📧 Email</button>
    <button type="button" onclick="window.location.reload()" class="btn btn-ghost btn-sm">🔄 Refresh</button>
  </div>
  <div style="display:flex;align-items:center;gap:10px;">
    <span id="attach-name" style="font-size:11px;color:var(--c-primary);font-weight:600;"></span>
    <button type="button" id="btn-draft" class="btn btn-ghost btn-sm">📝 Save Draft</button>
    <button type="submit" class="btn btn-primary btn-sm">💾 Save Purchase</button>
    <a href="{{ route('purchases.index') }}" class="btn btn-red btn-sm">✕ Exit</a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:12px;align-items:start;" class="purchase-layout">

{{-- ══ LEFT MAIN ══ --}}
<div style="display:flex;flex-direction:column;gap:10px;">

  {{-- ROW 1: Vendor & Document Info --}}
  <div class="card card-pad" style="padding:12px;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
      
      {{-- Header Left: Vendor & Location --}}
      <div style="display:flex;flex-direction:column;gap:8px;">
        <div style="display:grid;grid-template-columns:100px 1fr;gap:8px;align-items:center;">
          <label style="font-size:12px;font-weight:600;color:var(--text-2);">Vendor *</label>
          <select name="supplier_id" id="supplier_id" class="select2" required>
            <option value="">Select Vendor…</option>
            @foreach($suppliers as $s)
            <option value="{{ $s->id }}" data-balance="{{ $s->balance ?? '0.00' }}">{{ $s->name }}</option>
            @endforeach
          </select>
        </div>
        <div style="display:grid;grid-template-columns:100px 1fr;gap:8px;align-items:center;">
          <label style="font-size:12px;font-weight:600;color:var(--text-2);">Purchase A/C</label>
          <select name="purchase_account" class="select2">
            <option value="credit">Credit Purchase</option>
            <option value="cash">Cash Purchase</option>
          </select>
        </div>
        <div style="display:grid;grid-template-columns:100px 1fr;gap:8px;align-items:center;">
          <label style="font-size:12px;font-weight:600;color:var(--text-2);">Location *</label>
          <select name="branch_id" class="select2" required>
            @foreach($branches as $b)
            <option value="{{ $b->id }}">{{ $b->name }}</option>
            @endforeach
          </select>
        </div>
        <div style="display:grid;grid-template-columns:100px 1fr;gap:8px;align-items:center;">
          <label style="font-size:12px;font-weight:600;color:var(--text-2);">Job/Project</label>
          <input type="text" name="job_project" placeholder="Optional…" style="padding:6px 10px;border:1.5px solid var(--border);border-radius:6px;font-size:12px;outline:none;">
        </div>
      </div>

      {{-- Header Right: Dates & Invoice --}}
      <div style="display:flex;flex-direction:column;gap:8px;">
        <div style="display:grid;grid-template-columns:100px 1fr;gap:8px;align-items:center;">
          <label style="font-size:12px;font-weight:600;color:var(--text-2);">Invoice No</label>
          <input type="text" name="invoice_no" placeholder="Enter Invoice #…" style="padding:6px 10px;border:1.5px solid var(--border);border-radius:6px;font-size:12px;outline:none;">
        </div>
        <div style="display:grid;grid-template-columns:100px 1fr;gap:8px;align-items:center;">
          <label style="font-size:12px;font-weight:600;color:var(--text-2);">Due Date</label>
          <input type="date" name="due_date" style="padding:6px 10px;border:1.5px solid var(--border);border-radius:6px;font-size:12px;outline:none;">
        </div>
        <div style="display:grid;grid-template-columns:100px 1fr;gap:8px;align-items:center;">
          <label style="font-size:12px;font-weight:600;color:var(--text-2);">P.O No</label>
          <input type="text" name="po_no" placeholder="PO #" style="padding:6px 10px;border:1.5px solid var(--border);border-radius:6px;font-size:12px;outline:none;">
        </div>
        <div style="display:grid;grid-template-columns:100px 1fr;gap:8px;align-items:center;">
          <label style="font-size:12px;font-weight:600;color:var(--text-2);">Date *</label>
          <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}" required style="padding:6px 10px;border:1.5px solid var(--border);border-radius:6px;font-size:12px;outline:none;">
        </div>
      </div>

    </div>
  </div>

  {{-- ══ ITEM ENTRY GRID ══ --}}
  <div class="card" style="overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;border-bottom:1px solid var(--border);background:var(--bg);">
      <div style="display:flex;gap:6px;align-items:center;">
        <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);">Item Entry Grid</span>
        <div style="position:relative;margin-left:15px;">
          <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:12px;">🔖</span>
          <input type="text" id="barcode-input" placeholder="Barcode Scan…" style="padding:4px 10px 4px 30px;border:1.5px solid var(--border);border-radius:6px;font-size:11px;width:180px;outline:none;">
        </div>
      </div>
      <button type="button" id="add-row" class="btn btn-ghost btn-sm" style="font-size:11px;">+ Add Row</button>
    </div>

    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:12px;" id="items-table">
        <thead>
          <tr style="background:var(--bg);border-bottom:2px solid var(--border);">
            <th style="padding:8px 10px;text-align:center;font-weight:700;color:var(--text-3);width:40px;">S.No</th>
            <th style="padding:8px 10px;text-align:left;font-weight:700;color:var(--text-3);">Item Name</th>
            <th style="padding:8px 10px;text-align:left;font-weight:700;color:var(--text-3);width:120px;">Item Code</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);width:70px;">Qty</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);width:100px;">Rate</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);width:100px;">Disc.</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);width:110px;">Amount</th>
            <th style="width:30px;"></th>
          </tr>
        </thead>
        <tbody id="items-tbody">
          @for($r=0;$r<8;$r++)
          <tr class="item-row" style="border-bottom:1px solid var(--border);height:36px;">
            <td style="padding:4px 10px;text-align:center;color:var(--text-3);" class="s-no">{{ $r+1 }}</td>
            <td style="padding:3px 4px;">
              <input type="hidden" name="items[{{ $r }}][product_id]" class="item-pid">
              <input type="text" class="item-name" placeholder="Click to Search…" readonly 
                style="width:100%;background:transparent;border:none;font-size:12px;outline:none;cursor:pointer;padding:4px 6px;">
            </td>
            <td style="padding:3px 4px;"><input type="text" name="items[{{ $r }}][item_code]" class="item-code" readonly style="width:100%;background:transparent;border:none;font-size:11px;font-family:monospace;color:var(--text-3);outline:none;"></td>
            <td style="padding:3px 4px;"><input type="number" name="items[{{ $r }}][quantity]" class="item-qty" style="width:100%;background:transparent;border:none;font-size:12px;text-align:right;outline:none;"></td>
            <td style="padding:3px 4px;"><input type="number" step="0.01" name="items[{{ $r }}][rate]" class="item-rate" style="width:100%;background:transparent;border:none;font-size:12px;text-align:right;outline:none;"></td>
            <td style="padding:3px 4px;"><input type="number" step="0.01" name="items[{{ $r }}][discount_amount]" class="item-disc" value="0" style="width:100%;background:transparent;border:none;font-size:12px;text-align:right;outline:none;"></td>
            <td style="padding:4px 10px;text-align:right;font-weight:700;color:var(--text-1);"><span class="line-total">0.00</span></td>
            <td style="padding:3px 4px;text-align:center;"><button type="button" class="remove-row" style="color:var(--c-red);font-size:16px;cursor:pointer;background:none;border:none;line-height:1;display:none;">×</button></td>
          </tr>
          @endfor
        </tbody>
      </table>
    </div>
  </div>

  {{-- Footer: Remarks --}}
  <div class="card card-pad" style="padding:12px;">
    <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--text-3);margin-bottom:6px;display:block;">Remarks</label>
    <textarea name="remarks" id="remarks" rows="2" style="width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:8px;padding:10px;font-size:13px;outline:none;resize:none;" placeholder="Enter purchase remarks here…"></textarea>
  </div>

</div>{{-- end left --}}

{{-- ══ RIGHT COLUMN: SUMMARY ══ --}}
<div style="display:flex;flex-direction:column;gap:10px;">

  <div class="card card-pad" style="padding:15px;">
    <div style="font-size:11px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:12px;padding-bottom:8px;border-bottom:1px solid var(--border);">Summary</div>
    
    <div style="display:flex;flex-direction:column;gap:10px;font-size:13px;">
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Total Qty</span>
        <span id="summary-qty" style="font-weight:700;">0</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Gross Amount</span>
        <span id="summary-gross" style="font-weight:700;">0.00</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Item Discount</span>
        <span id="summary-item-disc" style="font-weight:700;color:var(--c-green);">0.00</span>
      </div>
      
      <div class="divider" style="margin:5px 0;"></div>
      
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);font-weight:600;">Sub Total</span>
        <span id="summary-subtotal" style="font-weight:700;">0.00</span>
      </div>

      <div style="display:flex;flex-direction:column;gap:4px;margin-top:5px;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <label style="font-size:12px;color:var(--text-2);">Overall Disc.</label>
          <input type="number" step="0.01" name="discount_amount" id="input-overall-disc" value="0" style="width:100px;padding:5px 8px;border:1.5px solid var(--border);border-radius:6px;text-align:right;font-size:12px;outline:none;">
        </div>
        <div style="display:flex;align-items:center;gap:6px;margin-top:2px;">
          <input type="checkbox" id="chk-no-dist" style="width:13px;height:13px;">
          <label for="chk-no-dist" style="font-size:11px;color:var(--text-3);">Don't Distribute</label>
        </div>
      </div>

      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Tax (Exclusive)</span>
        <input type="number" step="0.01" name="tax_amount" id="input-tax" value="0" style="width:100px;padding:5px 8px;border:1.5px solid var(--border);border-radius:6px;text-align:right;font-size:12px;outline:none;">
      </div>

      <div style="display:flex;justify-content:space-between;align-items:center;">
        <span style="color:var(--text-2);">Charges/Adj.</span>
        <input type="number" step="0.01" name="charges" id="input-charges" value="0" style="width:100px;padding:5px 8px;border:1.5px solid var(--border);border-radius:6px;text-align:right;font-size:12px;outline:none;">
      </div>

      <div class="divider" style="margin:8px 0;"></div>

      <div style="background:var(--c-primary);border-radius:var(--radius-md);padding:12px;text-align:center;">
        <div style="font-size:10px;color:rgba(255,255,255,0.8);text-transform:uppercase;font-weight:600;margin-bottom:4px;">Net Amount</div>
        <div id="summary-net" style="font-family:var(--font-display);font-size:28px;font-weight:800;color:#fff;letter-spacing:-0.5px;">0.00</div>
      </div>

      <div id="vendor-balance-box" style="margin-top:5px;padding:10px;background:var(--c-orange-l);border:1px solid var(--c-orange);border-radius:var(--radius-md);display:none;">
        <div style="font-size:11px;color:var(--c-orange);font-weight:700;">Vendor Balance</div>
        <div id="vendor-balance-val" style="font-size:16px;font-weight:700;color:var(--c-orange);">QR 0.00</div>
      </div>

    </div>
  </div>

  <div style="display:flex;flex-direction:column;gap:8px;">
    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;font-size:15px;padding:12px;">✓ Save Purchase</button>
    <a href="{{ route('purchases.index') }}" class="btn btn-ghost btn-lg" style="width:100%;justify-content:center;font-size:14px;">✕ Cancel</a>
  </div>

</div>{{-- end right --}}
</div>{{-- end grid --}}
</form>

{{-- ════ MODALS ════ --}}

{{-- Item Search Modal (POS Style) --}}
<div id="modal-item-search" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:1000;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
  <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:680px;max-height:85vh;display:flex;flex-direction:column;overflow:hidden;">
    <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
      <div style="font-family:var(--font-display);font-size:15px;font-weight:700;">🔍 Select Item</div>
      <button type="button" onclick="$('modal-item-search').style.display='none'" style="width:30px;height:30px;border-radius:50%;background:var(--bg);border:none;cursor:pointer;font-size:18px;color:var(--text-2);">×</button>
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
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Rate</th>
            <th style="padding:8px 10px;border-bottom:2px solid var(--border);"></th>
          </tr>
        </thead>
        <tbody id="item-modal-body"></tbody>
      </table>
    </div>
  </div>
</div>

{{-- Find Purchase Modal --}}
<div id="modal-find-purchase" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:1000;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
  <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:750px;max-height:85vh;display:flex;flex-direction:column;overflow:hidden;">
    <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
      <div style="font-family:var(--font-display);font-size:15px;font-weight:700;">🔍 Find Purchase</div>
      <button type="button" onclick="$('modal-find-purchase').style.display='none'" style="width:30px;height:30px;border-radius:50%;background:var(--bg);border:none;cursor:pointer;font-size:18px;color:var(--text-2);">×</button>
    </div>
    <div style="padding:12px 18px;border-bottom:1px solid var(--border);">
      <input type="text" id="find-purchase-search" placeholder="Search by Purchase #, Invoice #, Vendor…"
        style="width:100%;background:var(--bg);border:2px solid var(--border);border-radius:var(--radius-md);padding:10px 14px;font-size:14px;outline:none;">
    </div>
    <div style="overflow-y:auto;flex:1;">
      <table style="width:100%;border-collapse:collapse;font-size:12px;">
        <thead style="position:sticky;top:0;background:var(--bg);z-index:1;">
          <tr>
            <th style="padding:8px 14px;text-align:left;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Purchase #</th>
            <th style="padding:8px 10px;text-align:left;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Vendor</th>
            <th style="padding:8px 10px;text-align:left;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Date</th>
            <th style="padding:8px 10px;text-align:right;font-weight:700;color:var(--text-3);border-bottom:2px solid var(--border);">Amount</th>
            <th style="padding:8px 10px;border-bottom:2px solid var(--border);"></th>
          </tr>
        </thead>
        <tbody id="find-purchase-body"></tbody>
      </table>
    </div>
  </div>
</div>

{{-- Import Modal --}}
<div id="modal-import" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;">
  <div style="background:var(--surface);border-radius:var(--radius-xl);padding:24px;width:100%;max-width:500px;text-align:center;box-shadow:var(--shadow-lg);">
    <div style="font-size:18px;font-weight:700;margin-bottom:10px;">📊 Import Excel Invoice</div>
    <p style="font-size:13px;color:var(--text-3);margin-bottom:15px;">Upload your Excel file to automatically populate the item grid.</p>
    
    <div style="background:var(--bg);padding:12px;border-radius:8px;margin-bottom:20px;text-align:left;border:1px dashed var(--border);">
      <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--text-3);margin-bottom:6px;">Required Excel Columns:</div>
      <div style="display:flex;flex-wrap:wrap;gap:8px;">
        @foreach(['Item Code/SKU', 'Item Name', 'Qty', 'Rate', 'Discount'] as $col)
        <span style="font-size:11px;background:var(--surface);padding:3px 8px;border-radius:4px;border:1px solid var(--border);color:var(--text-2);">{{ $col }}</span>
        @endforeach
      </div>
    </div>

    <input type="file" id="import-file" style="margin-bottom:20px;font-size:13px;">
    
    <div style="display:flex;gap:10px;justify-content:center;margin-top:10px;">
      <button type="button" onclick="$('modal-import').style.display='none'" class="btn btn-ghost">Cancel</button>
      <button type="button" class="btn btn-primary">Process File</button>
    </div>
  </div>
</div>

@push('styles')
<style>
@media(max-width:1024px){.purchase-layout{grid-template-columns:1fr !important;}}
.item-row:hover{background:var(--bg);}
.item-row td input:focus{border-color:var(--border-focus) !important;background:var(--surface) !important;border:1.5px solid var(--border-focus) !important;border-radius:4px;}
.select2-container--default .select2-selection--single { border: 1.5px solid var(--border) !important; border-radius: 6px !important; height: 32px !important; font-size: 12px !important; }
.select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 30px !important; }
.select2-container--default .select2-selection--single .select2-selection__arrow { height: 30px !important; }
</style>
@endpush

@push('scripts')
<script>
// Global helper for ID lookup
window.$ = function(id) { return document.getElementById(id); };

(function(){
'use strict';

var PRODUCTS = {!! json_encode($products->map(fn($p)=>[
  'id'=>$p->id,'name'=>$p->name,'sku'=>$p->sku,'barcode'=>$p->barcode,
  'purchase_price'=>(float)$p->purchase_price
])->values()) !!};

var selectedRow = null;

function setTxt(id,v){var e=$(id);if(e)e.textContent=v;}
function getNum(id){var e=$(id);return e?parseFloat(e.value)||0:0;}

/* ── Calculations ── */
function recalc(){
  var totalQty=0, grossAmt=0, itemDiscTotal=0;
  
  document.querySelectorAll('#items-tbody .item-row').forEach(function(row){
    var pid = row.querySelector('.item-pid').value;
    if(!pid) return;

    var qty = parseFloat(row.querySelector('.item-qty').value)||0;
    var rate = parseFloat(row.querySelector('.item-rate').value)||0;
    var disc = parseFloat(row.querySelector('.item-disc').value)||0;
    
    var rowAmt = (qty * rate) - disc;
    
    totalQty += qty;
    grossAmt += (qty * rate);
    itemDiscTotal += disc;
    
    row.querySelector('.line-total').textContent = rowAmt.toFixed(2);
    row.querySelector('.remove-row').style.display = 'block';
  });

  var subTotal = grossAmt - itemDiscTotal;
  var overallDisc = getNum('input-overall-disc');
  var tax = getNum('input-tax');
  var charges = getNum('input-charges');
  
  var netAmt = subTotal - overallDisc + tax + charges;

  setTxt('summary-qty', totalQty);
  setTxt('summary-gross', grossAmt.toFixed(2));
  setTxt('summary-item-disc', itemDiscTotal.toFixed(2));
  setTxt('summary-subtotal', subTotal.toFixed(2));
  setTxt('summary-net', netAmt.toFixed(2));
}

/* ── Row Logic ── */
function wireRow(row){
  row.querySelector('.item-name').addEventListener('click', function(){
    selectedRow = row;
    openItemSearch();
  });

  ['item-qty','item-rate','item-disc'].forEach(function(cls){
    var el = row.querySelector('.'+cls);
    if(el) el.addEventListener('input', recalc);
  });

  row.querySelector('.remove-row').addEventListener('click', function(){
    clearRow(row);
    recalc();
  });
}

function clearRow(row){
  row.querySelector('.item-pid').value = '';
  row.querySelector('.item-name').value = '';
  row.querySelector('.item-code').value = '';
  row.querySelector('.item-qty').value = '';
  row.querySelector('.item-rate').value = '';
  row.querySelector('.item-disc').value = '0';
  row.querySelector('.line-total').textContent = '0.00';
  row.querySelector('.remove-row').style.display = 'none';
}

function fillRow(row, p){
  row.querySelector('.item-pid').value = p.id;
  row.querySelector('.item-name').value = p.name;
  row.querySelector('.item-code').value = p.sku || '';
  row.querySelector('.item-rate').value = p.purchase_price.toFixed(2);
  if(!row.querySelector('.item-qty').value) row.querySelector('.item-qty').value = 1;
  
  // Auto-fetch last purchase rate
  fetch('{{ route("purchases.last-rate") }}?product_id=' + p.id)
    .then(r => r.json()).then(d => {
      if(d.last_rate > 0) row.querySelector('.item-rate').value = d.last_rate.toFixed(2);
      recalc();
    });
}

function getNextEmptyRow(){
  var rows = document.querySelectorAll('#items-tbody .item-row');
  for(var i=0; i<rows.length; i++){ if(!rows[i].querySelector('.item-pid').value) return rows[i]; }
  return null;
}

function addRow(){
  var tbody = $('items-tbody');
  var idx = tbody.querySelectorAll('.item-row').length;
  var tr = document.createElement('tr');
  tr.className = 'item-row';
  tr.style.cssText = 'border-bottom:1px solid var(--border);height:36px;';
  tr.innerHTML = `
    <td style="padding:4px 10px;text-align:center;color:var(--text-3);" class="s-no">${idx+1}</td>
    <td style="padding:3px 4px;">
      <input type="hidden" name="items[${idx}][product_id]" class="item-pid">
      <input type="text" class="item-name" placeholder="Click to Search…" readonly 
        style="width:100%;background:transparent;border:none;font-size:12px;outline:none;cursor:pointer;padding:4px 6px;">
    </td>
    <td style="padding:3px 4px;"><input type="text" name="items[${idx}][item_code]" class="item-code" readonly style="width:100%;background:transparent;border:none;font-size:11px;font-family:monospace;color:var(--text-3);outline:none;"></td>
    <td style="padding:3px 4px;"><input type="number" name="items[${idx}][quantity]" class="item-qty" style="width:100%;background:transparent;border:none;font-size:12px;text-align:right;outline:none;"></td>
    <td style="padding:3px 4px;"><input type="number" step="0.01" name="items[${idx}][rate]" class="item-rate" style="width:100%;background:transparent;border:none;font-size:12px;text-align:right;outline:none;"></td>
    <td style="padding:3px 4px;"><input type="number" step="0.01" name="items[${idx}][discount_amount]" class="item-disc" value="0" style="width:100%;background:transparent;border:none;font-size:12px;text-align:right;outline:none;"></td>
    <td style="padding:4px 10px;text-align:right;font-weight:700;color:var(--text-1);"><span class="line-total">0.00</span></td>
    <td style="padding:3px 4px;text-align:center;"><button type="button" class="remove-row" style="color:var(--c-red);font-size:16px;cursor:pointer;background:none;border:none;line-height:1;display:none;">×</button></td>
  `;
  tbody.appendChild(tr);
  wireRow(tr);
}

/* ── Item Search ── */
function openItemSearch(){ 
  $('modal-item-search').style.display = 'flex'; 
  $('item-modal-search').value = ''; 
  $('item-modal-search').focus(); 
  renderItems(''); 
}
function renderItems(q){
  q = q.toLowerCase().trim();
  var matches = !q ? PRODUCTS.slice(0, 20) : PRODUCTS.filter(p => (p.name + (p.sku||'') + (p.barcode||'')).toLowerCase().includes(q));
  var tbody = $('item-modal-body'); tbody.innerHTML = '';
  matches.forEach(p => {
    var tr = document.createElement('tr');
    tr.style.cssText = 'border-bottom:1px solid var(--border);cursor:pointer;';
    tr.innerHTML = `<td style="padding:8px 14px;">${p.name}</td><td style="padding:8px 10px;">${p.sku||''}</td><td style="padding:8px 10px;text-align:right;">${p.purchase_price.toFixed(2)}</td><td style="padding:8px 10px;"><button type="button" class="btn btn-primary btn-sm">Select</button></td>`;
    tr.onclick = function(){
      var row = selectedRow || getNextEmptyRow();
      if(!row) { addRow(); row = document.querySelector('#items-tbody .item-row:last-child'); }
      fillRow(row, p);
      $('modal-item-search').style.display = 'none';
      selectedRow = null;
    };
    tbody.appendChild(tr);
  });
}

/* ── Find Purchase ── */
$('btn-find').onclick = function(){
  $('modal-find-purchase').style.display = 'flex';
  $('find-purchase-search').value = '';
  $('find-purchase-search').focus();
  renderFindPurchases('');
};

function renderFindPurchases(q){
  fetch('{{ route("purchases.search") }}?q=' + encodeURIComponent(q))
    .then(r => r.json()).then(d => {
      var tbody = $('find-purchase-body'); tbody.innerHTML = '';
      (d.purchases||[]).forEach(p => {
        var tr = document.createElement('tr');
        tr.style.cssText = 'border-bottom:1px solid var(--border);cursor:pointer;';
        tr.innerHTML = `
          <td style="padding:8px 14px;font-weight:600;color:var(--c-primary);">${p.purchase_no}</td>
          <td style="padding:8px 10px;">${p.supplier_name}</td>
          <td style="padding:8px 10px;">${p.purchase_date}</td>
          <td style="padding:8px 10px;text-align:right;font-weight:700;">QR ${p.net_amount.toFixed(2)}</td>
          <td style="padding:8px 10px;"><span style="padding:2px 6px;border-radius:4px;font-size:10px;background:var(--bg);">${p.status}</span></td>
        `;
        tbody.appendChild(tr);
      });
    });
}

/* ── Barcode Logic ── */
var bcTimer;
$('barcode-input').oninput = function(){
  clearTimeout(bcTimer);
  var v = this.value.trim(); if(!v) return;
  bcTimer = setTimeout(function(){
    var m = PRODUCTS.find(p => (p.sku||'').toLowerCase()===v.toLowerCase() || (p.barcode||'').toLowerCase()===v.toLowerCase());
    if(m){
      var row = getNextEmptyRow();
      if(!row) { addRow(); row = document.querySelector('#items-tbody .item-row:last-child'); }
      fillRow(row, m);
      $('barcode-input').value = '';
    }
  }, 400);
};

/* ── Init ── */
document.querySelectorAll('#items-tbody .item-row').forEach(wireRow);
$('add-row').onclick = addRow;
['input-overall-disc','input-tax','input-charges'].forEach(id => $(id).oninput = recalc);

$('item-modal-search').oninput = e => renderItems(e.target.value);
$('find-purchase-search').oninput = e => renderFindPurchases(e.target.value);
$('btn-import').onclick = () => $('modal-import').style.display = 'flex';

/* ── Vendor Balance ── */
$('#supplier_id').onchange = function(){
  var opt = this.options[this.selectedIndex];
  if(opt && opt.value){
    $('vendor-balance-box').style.display = 'block';
    setTxt('vendor-balance-val', 'QR ' + (opt.dataset.balance || '0.00'));
  } else {
    $('vendor-balance-box').style.display = 'none';
  }
};

/* ── Draft Logic ── */
$('btn-draft').onclick = function(){
  $('purchase-status').value = 'draft';
  $('purchase-form').dispatchEvent(new Event('submit'));
};

/* ── Form Submit ── */
$('purchase-form').onsubmit = function(e){
  e.preventDefault();
  var hasItem = Array.from(document.querySelectorAll('.item-pid')).some(s => s.value);
  if(!hasItem){ alert('Please add at least one item.'); return; }

  // Item indexing fix
  var newIdx = 0;
  document.querySelectorAll('#items-tbody .item-row').forEach(row => {
    var pid = row.querySelector('.item-pid');
    if(pid.value){
      pid.name = `items[${newIdx}][product_id]`;
      row.querySelector('.item-code').name = `items[${newIdx}][item_code]`;
      row.querySelector('.item-qty').name = `items[${newIdx}][quantity]`;
      row.querySelector('.item-rate').name = `items[${newIdx}][rate]`;
      row.querySelector('.item-disc').name = `items[${newIdx}][discount_amount]`;
      newIdx++;
    } else {
      row.querySelectorAll('[name]').forEach(el => el.removeAttribute('name'));
    }
  });

  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Saving...';
  
  var fd = new FormData(this);
  fetch(this.action, { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } })
    .then(r => r.json()).then(d => {
      if(d.success) window.location.href = d.redirect;
      else { alert(d.message || 'Error saving'); btn.disabled = false; btn.textContent = '💾 Save Purchase'; }
    });
};

window.updateAttachLabel = function(input){
  if(input.files && input.files[0]) setTxt('attach-name', '📎 ' + input.files[0].name);
};

/* ── Keyboard Navigation ── */
document.addEventListener('keydown', function(e) {
  if (e.key === 'Enter') {
    var target = e.target;
    if (target.tagName === 'INPUT' && (target.classList.contains('item-qty') || target.classList.contains('item-rate') || target.classList.contains('item-disc'))) {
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

recalc();
})();
</script>
@endpush
@endsection
