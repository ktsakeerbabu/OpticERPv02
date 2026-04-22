@extends('layouts.app')
@section('title', 'Stock Transfer IN')

@section('content')
<div class="page-header animate-in">
    <div>
        <div class="page-title">Stock Transfer IN</div>
        <div class="page-sub">View transfers from other shops and confirm receipt into your branch stock</div>
    </div>
    <a href="{{ route('inventory.transfers.index') }}" class="btn btn-ghost btn-sm">← Back to List</a>
</div>

@if(session('success'))
<div class="alert alert-success" style="margin-bottom:12px;">{{ session('success') }}</div>
@endif

@if($pickableBranches->count() > 1)
<div class="card card-pad animate-in" style="margin-bottom:12px;">
    <div class="section-title">Receiving location</div>
    <form method="get" action="{{ route('inventory.transfers.create_in') }}" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;">
        <div class="field" style="margin:0;min-width:220px;">
            <label>Shop / Branch receiving stock</label>
            <select name="receive_branch_id" class="select2" onchange="this.form.submit()">
                <option value="all" @selected($receiveBranchId === null)>All accessible locations</option>
                @foreach($pickableBranches as $b)
                    <option value="{{ $b->id }}" @selected((int)$receiveBranchId === (int)$b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Apply</button>
    </form>
</div>
@endif

<div class="card card-pad animate-in" style="max-width: 1000px; margin: 0 auto;">
    @if($pendingTransfers->isEmpty())
    <div style="text-align:center;padding:40px;color:var(--text-3);border:1px dashed var(--border);border-radius:var(--radius-lg);">
        <div style="font-size:32px;margin-bottom:10px;">📭</div>
        <p>No pending transfers to <strong>{{ $receiveBranchId ? (\App\Models\Branch::find($receiveBranchId)->name ?? 'this location') : 'any of your accessible locations' }}</strong>.</p>
        <p style="font-size:12px;margin-top:10px;">Wait for other branches to initiate a <strong>Transfer OUT</strong> to this shop. They will appear here for you to confirm.</p>
        <div style="margin-top:20px;">
            <a href="{{ route('inventory.transfers.index') }}" class="btn btn-ghost btn-sm">Check All Transfer History</a>
        </div>
    </div>
    @else
    <div class="section-title">Pending Transfers to Receive ({{ $receiveBranchId ? (\App\Models\Branch::find($receiveBranchId)->name) : 'All Locations' }})</div>
    <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Transfer No</th>
                    <th>From Shop</th>
                    <th>To Shop</th>
                    <th>Date Sent</th>
                    <th style="text-align:right;">Items</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingTransfers as $t)
                <tr>
                    <td><span class="badge badge-gray">{{ $t->transfer_no }}</span></td>
                    <td>{{ $t->fromLocation?->name ?? '—' }}</td>
                    <td style="font-weight:600;color:var(--c-primary);">{{ $t->toLocation?->name ?? '—' }}</td>
                    <td>{{ $t->date?->format('d M Y') }}</td>
                    <td style="text-align:right;">{{ $t->items->count() }}</td>
                    <td style="text-align:right;">
                        <button type="button" class="btn btn-teal btn-sm view-transfer" data-id="{{ $t->id }}" data-no="{{ $t->transfer_no }}" data-from="{{ $t->fromLocation?->name ?? '—' }}" data-date="{{ $t->date?->format('d M Y') }}">View & Confirm</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div id="transfer_details" style="display:none; margin-top:32px; border-top:2px solid var(--border); padding-top:24px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <div style="display:flex; gap:20px;">
                <div>
                    <span style="font-size:11px;color:var(--text-3);text-transform:uppercase;font-weight:600;">Transfer No</span>
                    <div id="display_no" style="font-weight:700;"></div>
                </div>
                <div>
                    <span style="font-size:11px;color:var(--text-3);text-transform:uppercase;font-weight:600;">From shop</span>
                    <div id="display_from" style="font-weight:700;"></div>
                </div>
                <div>
                    <span style="font-size:11px;color:var(--text-3);text-transform:uppercase;font-weight:600;">Date sent</span>
                    <div id="display_date" style="font-weight:700;"></div>
                </div>
            </div>
            <button type="button" class="btn btn-ghost btn-sm" onclick="$('#transfer_details').hide()">Close View</button>
        </div>

        <div class="table-wrap">
            <table class="erp-table" id="receiveTable">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th style="text-align:right;">Qty to receive</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <form id="receiveForm" method="POST" style="margin-top:20px;">
            @csrf
            <button type="submit" class="btn btn-teal btn-lg" style="width:100%;" onclick="return confirm('Confirm receipt? This will add items to branch stock.')">Confirm receipt — add to branch stock</button>
        </form>
    </div>
    @endif
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('.select2').select2();

    const transferDetails = $('#transfer_details');
    const receiveTableBody = $('#receiveTable tbody');
    const receiveForm = $('#receiveForm');

    $('.view-transfer').on('click', function() {
        const transferId = $(this).data('id');
        const transferNo = $(this).data('no');
        const transferFrom = $(this).data('from');
        const transferDate = $(this).data('date');

        $('#display_no').text(transferNo);
        $('#display_from').text(transferFrom);
        $('#display_date').text(transferDate);

        receiveForm.attr('action', '{{ url('inventory/transfers') }}/' + transferId + '/receive');

        receiveTableBody.empty().append('<tr><td colspan="3" style="text-align:center;padding:20px;">Loading items...</td></tr>');
        transferDetails.fadeIn();
        
        // Scroll to details
        $('html, body').animate({
            scrollTop: transferDetails.offset().top - 100
        }, 500);

        $.get('{{ url('inventory/transfers') }}/' + transferId + '/items', function(items) {
            receiveTableBody.empty();
            items.forEach(function(item) {
                const name = item.product ? item.product.name : '—';
                const sku = item.product ? (item.product.sku || '—') : '—';
                receiveTableBody.append(
                    '<tr><td style="font-weight:600;">' + name + '</td><td style="font-family:monospace;font-size:12px;color:var(--text-3);">' + sku + '</td><td style="text-align:right;font-weight:700;color:var(--c-teal);">' + item.quantity + '</td></tr>'
                );
            });
        }).fail(function() {
            alert('Could not load transfer items.');
        });
    });
});
</script>
@endpush
@endsection
