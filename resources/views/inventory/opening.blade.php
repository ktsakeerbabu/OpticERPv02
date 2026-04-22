@extends('layouts.app')
@section('title', 'Opening Balance - Inventory')

@push('styles')
<style>
    .legacy-toolbar {
        display: flex;
        gap: 15px;
        padding: 8px 15px;
        background: #f8fafc;
        border-bottom: 2px solid var(--border);
        margin-bottom: 15px;
        border-radius: var(--radius-sm);
    }
    .tool-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
        font-size: 11px;
        font-weight: 600;
        color: var(--text-2);
        cursor: pointer;
        transition: var(--transition-s);
    }
    .tool-btn:hover { color: var(--c-primary); }
    .tool-icon { font-size: 18px; }

    .entry-header {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
        background: #fff;
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        margin-bottom: 15px;
    }

    .grid-wrap {
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        overflow: hidden;
        background: #fff;
    }
    .grid-table { width: 100%; border-collapse: collapse; }
    .grid-table th {
        background: #f1f5f9;
        padding: 10px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        color: var(--text-3);
        border-bottom: 2px solid var(--border);
    }
    .grid-table td {
        padding: 6px 10px;
        border-bottom: 1px solid var(--border);
    }
    .grid-input {
        width: 100%;
        border: 1px solid var(--border);
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 13px;
        outline: none;
    }
    .grid-input:focus { border-color: var(--c-primary); }

    .bottom-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid var(--border);
    }
</style>
@endpush

@section('content')
<div class="page-header" style="margin-bottom: 10px;">
    <h1 class="page-title" style="color: #4338ca; font-size: 24px;">Opening Balance - Inventory</h1>
</div>

{{-- TOOLBAR --}}
<div class="legacy-toolbar">
    <div class="tool-btn"><span class="tool-icon">⬅️</span><span>Previous</span></div>
    <div class="tool-btn"><span class="tool-icon">➡️</span><span>Next</span></div>
    <div class="tool-btn"><span class="tool-icon">❌</span><span>Delete</span></div>
    <div class="tool-btn" onclick="window.print()"><span class="tool-icon">🖨️</span><span>Print</span></div>
    <div class="tool-btn"><span class="tool-icon">🔍</span><span>Find</span></div>
    <div class="tool-btn"><span class="tool-icon">🕰️</span><span>History</span></div>
    <div class="tool-btn" onclick="document.getElementById('import-open-modal').style.display='block'"><span class="tool-icon">📥</span><span>Import</span></div>
    <div class="tool-btn"><span class="tool-icon">📊</span><span>Barcode</span></div>
    <div class="tool-btn" onclick="location.reload()"><span class="tool-icon">🔄</span><span>Refresh</span></div>
</div>

<form action="{{ route('inventory.opening.save') }}" method="POST">
    @csrf
    {{-- HEADER FIELDS --}}
    <div class="entry-header">
        <div class="field" style="margin-bottom:0">
            <label>Location (Branch)</label>
            <select name="branch_id" class="select2" required>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field" style="margin-bottom:0">
            <label>Doc No.</label>
            <input type="text" value="000{{ rand(10,99) }}" readonly style="background:#f1f5f9">
        </div>
        <div class="field" style="margin-bottom:0">
            <label>Date</label>
            <input type="date" value="{{ date('Y-m-d') }}">
        </div>
    </div>

    {{-- GRID --}}
    <div class="grid-wrap">
        <table class="grid-table">
            <thead>
                <tr>
                    <th style="width: 50px;">S.No</th>
                    <th>Item Name</th>
                    <th>Item Code</th>
                    <th style="width: 120px; text-align: right;">Qty</th>
                    <th style="width: 120px; text-align: right;">Rate</th>
                    <th style="width: 150px; text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $i => $p)
                <tr>
                    <td style="color: var(--text-3);">{{ $i + 1 }}</td>
                    <td style="font-weight: 600;">{{ $p->name }}<input type="hidden" name="items[{{ $i }}][product_id]" value="{{ $p->id }}"></td>
                    <td style="font-family: monospace; font-size: 12px; color: var(--text-3);">{{ $p->sku }}</td>
                    <td>
                        <input type="number" name="items[{{ $i }}][quantity]" value="0" min="0" class="grid-input qty-input" style="text-align: right;" oninput="calculateRow(this)">
                    </td>
                    <td>
                        <input type="number" step="0.01" value="{{ $p->selling_price }}" class="grid-input rate-input" style="text-align: right;" oninput="calculateRow(this)">
                    </td>
                    <td>
                        <input type="text" value="0.00" class="grid-input row-amount" style="text-align: right; background: #f8fafc;" readonly>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- FOOTER --}}
    <div class="bottom-bar">
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary" style="min-width: 100px;">Save</button>
            <button type="button" class="btn btn-ghost" onclick="location.reload()">Cancel</button>
            <a href="{{ route('dashboard') }}" class="btn btn-ghost">Exit</a>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 11px; color: var(--text-3); text-transform: uppercase; font-weight: 700;">Total Amount</div>
            <div id="grand-total" style="font-size: 24px; font-weight: 800; color: var(--c-primary-d);">0.00</div>
        </div>
    </div>
</form>

<div id="import-open-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.35);z-index:50;">
  <div class="card card-pad" style="max-width:520px;margin:8vh auto;">
    <div class="section-title">Import Opening Stock (CSV)</div>
    <form method="post" action="{{ route('inventory.opening.import') }}" enctype="multipart/form-data">
      @csrf
      <div class="field">
        <label>Branch</label>
        <select name="branch_id" class="select2" required>
          @foreach($branches as $b)
            <option value="{{ $b->id }}">{{ $b->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label>CSV File</label>
        <input type="file" name="file" accept=".csv" required>
        <div style="font-size:11px;color:var(--text-3);">Format: <code>sku,qty</code> (header required)</div>
      </div>
      <div style="display:flex;gap:8px;justify-content:flex-end;">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('import-open-modal').style.display='none'">Close</button>
        <button type="submit" class="btn btn-primary">Import</button>
      </div>
    </form>
  </div>
</div>

<script>
function calculateRow(input) {
    const tr = input.closest('tr');
    const qty = parseFloat(tr.querySelector('.qty-input').value) || 0;
    const rate = parseFloat(tr.querySelector('.rate-input').value) || 0;
    const amount = qty * rate;
    
    tr.querySelector('.row-amount').value = amount.toFixed(2);
    
    calculateGrandTotal();
}

function calculateGrandTotal() {
    let total = 0;
    document.querySelectorAll('.row-amount').forEach(el => {
        total += parseFloat(el.value) || 0;
    });
    document.getElementById('grand-total').textContent = total.toFixed(2);
}

// Initial calculation
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.qty-input').forEach(input => calculateRow(input));
});
</script>
@endsection
