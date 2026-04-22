@extends('layouts.app')
@section('title', 'Create Stock Transfer OUT')

@section('content')
<div class="page-header animate-in">
    <div>
        <div class="page-title">New Stock Transfer OUT</div>
        <div class="page-sub">Move stock to another branch or warehouse</div>
    </div>
    <a href="{{ route('inventory.transfers.index') }}" class="btn btn-ghost btn-sm">← Back to List</a>
</div>

<form action="{{ route('inventory.transfers.store_out') }}" method="POST" id="transferForm">
    @csrf
    <div style="display:grid;grid-template-columns:1fr 300px;gap:20px;" class="animate-in">
        <div>
            <div class="card card-pad" style="margin-bottom:20px;">
                <div class="section-title">Transfer Details</div>
                <div class="input-group">
                    <div class="field">
                        <label>Transfer Date</label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="field">
                        <label>Transfer No</label>
                        <input type="text" value="AUTO-GENERATED" disabled style="background:var(--bg);color:var(--text-3);">
                    </div>
                </div>
                <div class="input-group">
                    <div class="field">
                        <label>From Location (Source)</label>
                        @if($fromBranchId && $fromBranch)
                        <input type="hidden" name="from_location_id" id="from_location" value="{{ $fromBranchId }}">
                        <input type="text" value="{{ $fromBranch->name }}" readonly style="background:var(--bg);color:var(--text-1);cursor:not-allowed;">
                        <div style="font-size:11px;color:var(--text-3);margin-top:4px;">Locked to your login location. Cannot be changed.</div>
                        @else
                        <div class="alert alert-danger" style="margin:0;">No default branch for your user. Set <strong>branch</strong> on your user profile or contact admin.</div>
                        @endif
                    </div>
                    <div class="field">
                        <label>To Location (Destination)</label>
                        <select name="to_location_id" class="select2" required>
                            <option value="">Select Destination</option>
                            @foreach($branches as $b)
                            @if(!$fromBranchId || (int)$b->id !== (int)$fromBranchId)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                            @endif
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="card card-pad">
                <div class="section-title">Transfer Items</div>
                <div class="field" style="margin-bottom:20px;">
                    <label>Search Product (Name / SKU / Barcode)</label>
                    <select id="product_search" class="select2"></select>
                </div>

                <div class="table-wrap">
                    <table class="erp-table" id="itemsTable">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th style="width:120px;">Current Stock</th>
                                <th style="width:120px;">Transfer Qty</th>
                                <th style="width:50px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Items added via JS -->
                        </tbody>
                    </table>
                </div>
                <div id="no-items" style="text-align:center;padding:32px;color:var(--text-3);border:1px dashed var(--border);border-radius:var(--radius-md);margin-top:10px;">
                    Search and select products to add to the transfer.
                </div>
            </div>
        </div>

        <div>
            <div class="card card-pad" style="position:sticky;top:20px;">
                <div class="section-title">Transfer Notes</div>
                <div class="field">
                    <textarea name="notes" rows="5" placeholder="Reason for transfer, special instructions, etc."></textarea>
                </div>
                <div class="divider"></div>
                <button type="button" id="btn-barcode-print" class="btn btn-ghost btn-lg" style="width:100%;margin-bottom:10px;">🏷️ Barcode Print</button>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Submit Transfer OUT</button>
            </div>
        </div>
    </div>
</form>

<form method="POST" action="{{ route('inventory.transfers.out.barcode-print') }}" target="_blank" id="barcodePrintForm" style="display:none;">
    @csrf
    <input type="hidden" name="items_json" id="items_json">
</form>

@push('scripts')
<script>
$(document).ready(function() {
    $('.select2').not('#from_location').select2();

    const productSearch = $('#product_search');
    const itemsTableBody = $('#itemsTable tbody');
    const noItemsDiv = $('#no-items');
    let itemIndex = 0;

    productSearch.select2({
        placeholder: 'Search for a product...',
        ajax: {
            url: '{{ route("inventory.products.search") }}',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term,
                    branch_id: $('#from_location').val()
                };
            },
            processResults: function (data) {
                return { results: data };
            },
            cache: true
        }
    });

    productSearch.on('select2:select', function (e) {
        const product = e.params.data;
        addItemRow(product);
        $(this).val(null).trigger('change');
    });

    function addItemRow(product) {
        noItemsDiv.hide();
        
        // Check if already added
        if ($(`input[value="${product.id}"]`).length > 0) {
            alert('Product already added to list.');
            return;
        }

        const row = `
            <tr id="row-${itemIndex}">
                <td>
                    <input type="hidden" name="items[${itemIndex}][product_id]" value="${product.id}">
                    <div style="font-weight:600;">${product.name}</div>
                    <div style="font-size:11px;color:var(--text-3);">${product.sku}</div>
                </td>
                <td><span class="badge badge-gray">${product.stock}</span></td>
                <td>
                    <input type="number" name="items[${itemIndex}][quantity]" class="qty-input" value="1" min="1" max="${product.stock}" required style="width:100%;padding:6px;border:1.5px solid var(--border);border-radius:var(--radius-sm);">
                </td>
                <td>
                    <button type="button" class="btn btn-red btn-sm remove-row" data-row="row-${itemIndex}">×</button>
                </td>
            </tr>
        `;
        itemsTableBody.append(row);
        itemIndex++;
    }

    $(document).on('click', '.remove-row', function() {
        $(`#${$(this).data('row')}`).remove();
        if (itemsTableBody.children().length === 0) {
            noItemsDiv.show();
        }
    });

    $('#transferForm').on('submit', function(e) {
        if (!$('#from_location').val()) {
            e.preventDefault();
            alert('Your account has no default source branch.');
            return;
        }
        if (itemsTableBody.children().length === 0) {
            e.preventDefault();
            alert('Please add at least one item to the transfer.');
        }
    });

    $('#btn-barcode-print').on('click', function() {
        if (itemsTableBody.children().length === 0) {
            alert('Please add at least one item first.');
            return;
        }

        var items = [];
        $('#itemsTable tbody tr').each(function() {
            var pid = $(this).find('input[type="hidden"][name*="[product_id]"]').val();
            var qty = $(this).find('input.qty-input').val();
            if (pid && qty) {
                items.push({ product_id: parseInt(pid, 10), quantity: parseInt(qty, 10) });
            }
        });

        // Build a temporary POST form with proper array fields (items[0][product_id], items[0][quantity])
        var f = $('#barcodePrintForm');
        f.find('input[name^="items["]').remove();
        items.forEach(function(it, idx) {
            f.append(`<input type="hidden" name="items[${idx}][product_id]" value="${it.product_id}">`);
            f.append(`<input type="hidden" name="items[${idx}][quantity]" value="${it.quantity}">`);
        });
        f.trigger('submit');
    });
});
</script>
@endpush
@endsection
