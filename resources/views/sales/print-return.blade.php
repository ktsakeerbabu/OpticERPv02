<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Credit Note {{ $saleReturn->return_no }}</title>
  <style>
    body{font-family:Arial,sans-serif;font-size:12px;color:#111;margin:20px}
    .head{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px}
    table{width:100%;border-collapse:collapse}
    th,td{border:1px solid #ddd;padding:6px}
    th{background:#f5f5f5;text-align:left}
    .right{text-align:right}
  </style>
</head>
<body onload="window.print()">
  <div class="head">
    <div>
      <h3 style="margin:0 0 6px;">Credit Note</h3>
      <div><strong>Return No:</strong> {{ $saleReturn->return_no }}</div>
      <div><strong>Date:</strong> {{ $saleReturn->return_date?->format('d M Y') }}</div>
      <div><strong>Invoice Ref:</strong> {{ $saleReturn->sale?->invoice_no }}</div>
      <div><strong>Customer:</strong> {{ $saleReturn->customer?->name ?? 'Walk-in' }}</div>
    </div>
    <div class="right">
      <div><strong>Status:</strong> {{ strtoupper($saleReturn->status) }}</div>
      <div><strong>Refund Method:</strong> {{ strtoupper(str_replace('_',' ',$saleReturn->refund_method)) }}</div>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>Item</th><th>SKU</th><th class="right">Qty</th><th class="right">Price</th><th class="right">Amount</th>
      </tr>
    </thead>
    <tbody>
      @foreach($saleReturn->items as $it)
      <tr>
        <td>{{ $it->product?->name }}</td>
        <td>{{ $it->product?->sku }}</td>
        <td class="right">{{ $it->quantity }}</td>
        <td class="right">{{ number_format((float)$it->unit_price,2) }}</td>
        <td class="right">{{ number_format((float)$it->line_total,2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <h3 style="text-align:right;">Net Return: QR {{ number_format((float)$saleReturn->refund_amount,2) }}</h3>
</body>
</html>
