<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Transfer {{ $transfer->transfer_no }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff; color: #111; padding: 18px; }
        .no-print { display:flex; gap:8px; margin-bottom:12px; }
        .btn { padding:8px 14px; border-radius:8px; border:1px solid #d1d5db; background:#f8fafc; cursor:pointer; font-weight:700; }
        .btn-primary { background:#0ea5e9; color:#fff; border-color:#0284c7; }
        .hdr { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px; }
        .title { font-size:18px; font-weight:800; }
        .muted { color:#6b7280; font-size:12px; }
        table { width:100%; border-collapse: collapse; margin-top:10px; }
        th, td { border:1px solid #e5e7eb; padding:8px 10px; font-size:12px; }
        th { background:#f8fafc; text-align:left; }
        td.qty { text-align:right; font-weight:800; }
        @media print {
            .no-print { display:none !important; }
            body { padding: 6px; }
            @page { margin: 10mm; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn btn-primary" onclick="window.print()">🖨 Print</button>
        <button class="btn" onclick="window.history.back()">← Back</button>
    </div>

    <div class="hdr">
        <div>
            <div class="title">Stock Transfer</div>
            <div class="muted">{{ $transfer->transfer_no }} · {{ $transfer->date->format('d M Y') }}</div>
        </div>
        <div class="muted" style="text-align:right;">
            Created by: <strong>{{ $transfer->creator?->name }}</strong><br>
            Status: <strong>{{ strtoupper($transfer->status) }}</strong>
        </div>
    </div>

    <div class="muted">
        From: <strong>{{ $transfer->fromLocation?->name }}</strong> &nbsp;&nbsp;→&nbsp;&nbsp;
        To: <strong>{{ $transfer->toLocation?->name }}</strong>
    </div>

    @if($transfer->notes)
        <div class="muted" style="margin-top:8px;"><strong>Notes:</strong> {{ $transfer->notes }}</div>
    @endif

    <table>
        <thead>
        <tr>
            <th style="width:60%;">Product</th>
            <th>SKU</th>
            <th style="width:120px;text-align:right;">Qty</th>
        </tr>
        </thead>
        <tbody>
        @foreach($transfer->items as $item)
            <tr>
                <td><strong>{{ $item->product?->name }}</strong></td>
                <td>{{ $item->product?->sku }}</td>
                <td class="qty">{{ $item->quantity }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>

