<div style="padding:14px;">
  <div style="font-weight:700;font-size:14px;margin-bottom:12px;color:var(--text-1);">Purchasing History</div>
  @if($sales->count() > 0)
  <div style="border:1.5px solid var(--border);border-radius:var(--radius-md);overflow:hidden;">
    <table style="width:100%;border-collapse:collapse;font-size:12px;">
      <thead style="background:var(--bg);">
        <tr>
          <th style="padding:8px 10px;text-align:left;border-bottom:1px solid var(--border);">Invoice No.</th>
          <th style="padding:8px 10px;text-align:left;border-bottom:1px solid var(--border);">Date</th>
          <th style="padding:8px 10px;text-align:left;border-bottom:1px solid var(--border);">Branch</th>
          <th style="padding:8px 10px;text-align:right;border-bottom:1px solid var(--border);">Total</th>
          <th style="padding:8px 10px;text-align:right;border-bottom:1px solid var(--border);">Balance</th>
          <th style="padding:8px 10px;text-align:center;border-bottom:1px solid var(--border);">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($sales as $s)
        <tr style="border-bottom:1px solid var(--border);">
          <td style="padding:8px 10px;font-weight:600;">{{ $s->invoice_no }}</td>
          <td style="padding:8px 10px;">{{ $s->invoice_date?->format('d/m/Y') }}</td>
          <td style="padding:8px 10px;">{{ $s->branch?->name }}</td>
          <td style="padding:8px 10px;text-align:right;font-weight:600;">{{ number_format($s->grand_total, 2) }}</td>
          <td style="padding:8px 10px;text-align:right;color:{{ $s->balance_amount > 0 ? 'var(--c-red)' : 'var(--c-green)' }};font-weight:600;">{{ number_format($s->balance_amount, 2) }}</td>
          <td style="padding:8px 10px;text-align:center;">
            <a href="{{ route('sales.orders.print', $s) }}" target="_blank" class="btn btn-ghost btn-xs">🖨 Print</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @else
  <div style="padding:20px;text-align:center;color:var(--text-3);border:1.5px dashed var(--border);border-radius:var(--radius-md);">
    No purchasing history found.
  </div>
  @endif
</div>