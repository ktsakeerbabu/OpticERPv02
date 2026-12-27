@extends('layouts.app')
@section('title','Dashboard')

@section('content')
@php
  $canModule = fn (string $module, string $action = 'view') => auth()->user()?->hasPermission($module, $action) ?? false;
@endphp
<div class="dashboard-page">
<div class="page-header animate-in">
  <div>
    <div class="page-title"><span id="greeting">Good day</span> 👋</div>
    <div class="page-sub"><span id="live-clock"></span> · {{ now()->format('l, d F Y') }} · Main Branch</div>
  </div>
  <div style="display:flex;gap:8px;">
    @if($canModule('Reports'))
    <a href="{{ route('reports.daily-sales') }}" class="btn btn-ghost btn-sm">📤 Export</a>
    @endif
    @if($canModule('Sales Order'))
    <a href="{{ route('sales.orders.create') }}" class="btn btn-primary">+ New Order</a>
    @endif
  </div>
</div>

{{-- KPI CARDS --}}
<div class="kpi-grid">
  <div class="kpi-card animate-in" style="--kpi-color:#0ea5e9;--kpi-bg:linear-gradient(135deg, #0ea5e9, #6366f1);color:#fff;border:none;">
    <div class="kpi-header">
      <div class="kpi-icon" style="background:rgba(255,255,255,.2);color:#fff;">💰</div>
    </div>
    <div class="kpi-value" style="color:#fff;">QR {{ number_format($todaySales ?? 0, 0) }}</div>
    <div class="kpi-label" style="color:rgba(255,255,255,.8);">Today's Revenue</div>
    @if($canModule('Reports'))<a href="{{ route('reports.daily-sales') }}" class="kpi-link" style="color:rgba(255,255,255,.9);">View report →</a>@endif
  </div>
  <div class="kpi-card animate-in" style="--kpi-color:#14b8a6;--kpi-bg:linear-gradient(135deg, #14b8a6, #10b981);color:#fff;border:none;">
    <div class="kpi-header">
      <div class="kpi-icon" style="background:rgba(255,255,255,.2);color:#fff;">📅</div>
    </div>
    <div class="kpi-value" style="color:#fff;">QR {{ number_format($monthSales ?? 0, 0) }}</div>
    <div class="kpi-label" style="color:rgba(255,255,255,.8);">Month Sales</div>
    @if($canModule('Reports'))<a href="{{ route('reports.monthly-sales') }}" class="kpi-link" style="color:rgba(255,255,255,.9);">View report →</a>@endif
  </div>
  <div class="kpi-card animate-in" style="--kpi-color:#f97316;--kpi-bg:linear-gradient(135deg, #f97316, #fbbf24);color:#fff;border:none;">
    <div class="kpi-header">
      <div class="kpi-icon" style="background:rgba(255,255,255,.2);color:#fff;">⚠️</div>
    </div>
    <div class="kpi-value" style="color:#fff;">{{ $lowStockCount ?? 0 }}</div>
    <div class="kpi-label" style="color:rgba(255,255,255,.8);">Low Stock Items</div>
    @if($canModule('Reports'))<a href="{{ route('reports.low-stock') }}" class="kpi-link" style="color:rgba(255,255,255,.9);">View report →</a>@endif
  </div>
  <div class="kpi-card animate-in" style="--kpi-color:#8b5cf6;--kpi-bg:linear-gradient(135deg, #8b5cf6, #d946ef);color:#fff;border:none;">
    <div class="kpi-header">
      <div class="kpi-icon" style="background:rgba(255,255,255,.2);color:#fff;">🔬</div>
    </div>
    <div class="kpi-value" style="color:#fff;">{{ $pendingLabJobs ?? 0 }}</div>
    <div class="kpi-label" style="color:rgba(255,255,255,.8);">Pending Lab Jobs</div>
    @if($canModule('Sales Order'))<a href="{{ route('lab-jobs.index') }}" class="kpi-link" style="color:rgba(255,255,255,.9);">View all →</a>@endif
  </div>
</div>

{{-- CHARTS ROW --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;" class="dash-layout">
  <div class="card card-pad animate-in">
    <div class="section-title">📈 Revenue Trend (Last 7 Days)</div>
    <div style="height:260px;position:relative;">
      <canvas id="salesTrendChart"></canvas>
    </div>
  </div>
  <div class="card card-pad animate-in">
    <div class="section-title">🍩 Sales by Category</div>
    <div style="height:260px;position:relative;">
      <canvas id="categoryChart"></canvas>
    </div>
  </div>
</div>

{{-- MAIN GRID --}}
<div style="display:grid;grid-template-columns:1fr 340px;gap:16px;" class="dash-layout">

  <div style="display:flex;flex-direction:column;gap:16px;">

    {{-- Quick Actions --}}
    <div class="animate-in">
      <div class="section-title">Quick Actions</div>
      <div class="quick-actions">
        @foreach([
          ['New Sales Order','sales.orders.create','🛒','#0ea5e9','Sales Order'],
          ['Open POS','sales.pos','💳','#14b8a6','POS'],
          ['Add Customer','customers.create','👤','#8b5cf6','Customer Master'],
          ['New Lab Job','lab-jobs.create','🔬','#f43f5e','Sales Order'],
          ['New Purchase','purchases.create','📦','#f59e0b','Purchase'],
          ['Add Prescription','prescriptions.create','📋','#10b981','Customer Master'],
          ['Daily Report','reports.daily-sales','📊','#6366f1','Reports'],
          ['Stock Adjust','inventory.adjustments','⚖️','#64748b','Inventory']
        ] as [$label,$route,$icon,$color,$module])
        @if($canModule($module))
        <a href="{{ route($route) }}" class="qa-btn" style="--qa-color:{{ $color }};position:relative;overflow:hidden;">
          <div class="qa-icon" style="color:{{ $color }};">{{ $icon }}</div>
          {{ $label }}
          <div style="position:absolute;bottom:0;left:0;right:0;height:3px;background:{{ $color }};opacity:.2;"></div>
        </a>
        @endif
        @endforeach
      </div>
    </div>

    {{-- Recent Sales --}}
    <div class="card animate-in">
      <div class="card-pad" style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border);padding-bottom:14px;">
        <div class="section-title" style="margin-bottom:0;">Recent Orders</div>
        <a href="{{ route('sales.index') }}" class="btn btn-ghost btn-sm">View All</a>
      </div>
      <div class="table-wrap">
        <table class="erp-table">
          <thead>
            <tr>
              <th>Invoice</th>
              <th>Customer</th>
              <th>Date</th>
              <th>Job Status</th>
              <th>Payment</th>
              <th style="text-align:right;">Total</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentSales ?? [] as $s)
            <tr>
              <td>
                <a href="{{ route('sales.orders.show', $s) }}" class="cell-link">{{ $s->invoice_no }}</a>
              </td>
              <td>{{ $s->customer?->name ?? 'Walk-in' }}</td>
              <td>{{ $s->invoice_date?->format('d M Y') }}</td>
              <td>
                @php $jc = match($s->job_status ?? '') { 'delivered'=>'badge-teal','ready'=>'badge-green','received'=>'badge-gray', default=>'badge-orange' }; @endphp
                <span class="badge {{ $jc }}">{{ ucwords(str_replace('_',' ',$s->job_status ?? '—')) }}</span>
              </td>
              <td>
                @php $pc = match($s->payment_status) { 'paid'=>'badge-green','partial'=>'badge-orange', default=>'badge-red' }; @endphp
                <span class="badge {{ $pc }}">{{ ucfirst($s->payment_status) }}</span>
              </td>
              <td style="text-align:right;font-weight:700;">QR {{ number_format($s->grand_total, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:24px;color:var(--text-3);">No sales yet. <a href="{{ route('sales.orders.create') }}" class="cell-link">Create first order →</a></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>{{-- end left --}}

  {{-- RIGHT SIDEBAR --}}
  <div style="display:flex;flex-direction:column;gap:16px;" class="animate-in">

    {{-- Pending Collection --}}
    <div class="card card-pad">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
        <div class="section-title" style="margin-bottom:0;">⏳ Pending Collection</div>
        <a href="{{ route('sales.index') }}" class="btn btn-ghost btn-sm">All</a>
      </div>
      @php
        $pendingSales = \App\Models\Sale::with('customer')
          ->whereIn('payment_status',['unpaid','partial'])
          ->where('status','confirmed')
          ->latest('invoice_date')->take(5)->get();
      @endphp
      @forelse($pendingSales as $ps)
      <div class="pending-item">
        <div style="font-size:26px;">🧾</div>
        <div class="pending-info">
          <div class="pending-name">{{ $ps->customer?->name ?? 'Walk-in' }}</div>
          <div class="pending-detail">{{ $ps->invoice_no }} · {{ $ps->invoice_date?->diffForHumans() }}</div>
        </div>
        <div class="pending-amount">QR {{ number_format($ps->balance_amount, 0) }}</div>
      </div>
      @empty
      <div style="text-align:center;color:var(--text-3);font-size:13px;padding:16px;">✅ All collections cleared!</div>
      @endforelse
    </div>

    {{-- Quick Reports --}}
    <div class="card card-pad">
      <div class="section-title">📊 Quick Reports</div>
      <div style="display:flex;flex-direction:column;gap:8px;">
        @foreach([
          ['Daily Sales','reports.daily-sales','📅'],
          ['Monthly Sales','reports.monthly-sales','📆'],
          ['Profit Report','reports.profit','💹'],
          ['Stock Report','reports.stock','📦'],
          ['Low Stock','reports.low-stock','⚠️'],
          ['Purchase Report','reports.purchases','🏭'],
        ] as [$label,$route,$icon])
        <a href="{{ route($route) }}" class="qa-btn" style="flex-direction:row;justify-content:flex-start;padding:10px 14px;border-radius:12px;">
          <span>{{ $icon }}</span> <span style="font-weight:500;">{{ $label }}</span>
          <span style="margin-left:auto;opacity:.4;">→</span>
        </a>
        @endforeach
      </div>
    </div>

    {{-- Low Stock Alert --}}
    @if(($lowStockCount ?? 0) > 0)
    <div class="card card-pad" style="border-left:4px solid var(--c-red);">
      <div class="section-title" style="color:var(--c-red);">⚠️ Low Stock Alert</div>
      @php $lowItems = \App\Models\BranchProductStock::with(['product','branch'])->whereColumn('quantity','<=','reorder_level')->take(4)->get(); @endphp
      @foreach($lowItems as $ls)
      <div style="margin-bottom:10px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
          <div>
            <div style="font-size:13px;font-weight:600;">{{ $ls->product?->name }}</div>
            <div style="font-size:11px;color:var(--text-3);">{{ $ls->branch?->name }} · Reorder: {{ $ls->reorder_level }}</div>
          </div>
          <span class="badge {{ $ls->quantity <= 0 ? 'badge-red' : 'badge-orange' }}">{{ $ls->quantity }} left</span>
        </div>
        <div class="progress-bar">
          <div class="progress-fill" style="width:{{ $ls->reorder_level > 0 ? min(100,round($ls->quantity/$ls->reorder_level*100)) : 0 }}%;background:{{ $ls->quantity <= 0 ? 'var(--c-red)' : 'var(--c-orange)' }};"></div>
        </div>
      </div>
      @endforeach
      <a href="{{ route('reports.low-stock') }}" class="btn btn-ghost btn-sm" style="width:100%;margin-top:6px;justify-content:center;">All Low Stock →</a>
    </div>
    @endif

  </div>{{-- end right --}}
</div>

@push('styles')
<style>
@media(max-width:1100px){.dash-layout{grid-template-columns:1fr!important;}}
@media(max-width:640px){.quick-actions{grid-template-columns:repeat(2,1fr)!important;}}
.qa-btn:hover { border-color: var(--qa-color); color: var(--qa-color); transform: translateY(-2px); }
.qa-btn:hover .qa-icon { transform: scale(1.1); }
.qa-icon { transition: transform .2s ease; }
/* Keep dashboard text readable in light mode. */
html[data-theme="light"] .dashboard-page,
html[data-theme="light"] .dashboard-page .section-title,
html[data-theme="light"] .dashboard-page .pending-name,
html[data-theme="light"] .dashboard-page .pending-detail,
html[data-theme="light"] .dashboard-page .qa-btn,
html[data-theme="light"] .dashboard-page .erp-table td,
html[data-theme="light"] .dashboard-page .erp-table th,
html[data-theme="light"] .dashboard-page .kpi-value,
html[data-theme="light"] .dashboard-page .kpi-label,
html[data-theme="light"] .dashboard-page .kpi-link {
  color: #000000 !important;
}
html[data-theme="light"] .dashboard-page .kpi-icon {
  color: #000000 !important;
  background: rgba(0,0,0,0.1) !important;
}
html[data-theme="light"] .dashboard-page .kpi-card {
  background: #ffffff !important;
  border: 1px solid var(--border) !important;
}
html[data-theme="light"] .dashboard-page .kpi-card::before {
  display: none;
}
html[data-theme="light"] .dashboard-page .pending-detail,
html[data-theme="light"] .dashboard-page .page-sub,
html[data-theme="light"] .dashboard-page .kpi-label {
  color: var(--text-2);
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Live Clock & Greeting
  function updateClock() {
    const now = new Date();
    const hrs = now.getHours();
    const g = hrs < 12 ? 'Good morning' : hrs < 17 ? 'Good afternoon' : 'Good evening';
    document.getElementById('greeting').textContent = g;
    document.getElementById('live-clock').textContent = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit', second:'2-digit'});
  }
  setInterval(updateClock, 1000);
  updateClock();

  // Color variables for charts
  const isDark = document.documentElement.dataset.theme === 'dark';
  const textColor = isDark ? '#94a3b8' : '#64748b';
  const gridColor = isDark ? 'rgba(255,255,255,.05)' : 'rgba(0,0,0,.05)';

  // Sales Trend Chart
  const trendCtx = document.getElementById('salesTrendChart').getContext('2d');
  const salesData = {!! json_encode($salesTrend) !!};
  
  new Chart(trendCtx, {
    type: 'line',
    data: {
      labels: salesData.map(d => d.label),
      datasets: [{
        label: 'Revenue',
        data: salesData.map(d => d.total),
        borderColor: '#0ea5e9',
        backgroundColor: 'rgba(14,165,233,.1)',
        fill: true,
        tension: 0.4,
        borderWidth: 3,
        pointRadius: 4,
        pointBackgroundColor: '#0ea5e9'
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: { grid: { color: gridColor }, ticks: { color: textColor, font: { size: 10 } } },
        x: { grid: { display: false }, ticks: { color: textColor, font: { size: 10 } } }
      }
    }
  });

  // Category Chart
  const categoryCtx = document.getElementById('categoryChart').getContext('2d');
  const categoryData = {!! $categoryData->map(fn($c)=>(float)$c->total)->toJson() !!};
  const categoryLabels = {!! $categoryData->pluck('label')->toJson() !!};

  new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
      labels: categoryLabels,
      datasets: [{
        data: categoryData,
        backgroundColor: ['#0ea5e9', '#14b8a6', '#f59e0b', '#ef4444', '#8b5cf6', '#6366f1'],
        borderWidth: 0,
        hoverOffset: 15
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'right', labels: { color: textColor, boxWidth: 12, padding: 15, font: { size: 11 } } }
      },
      cutout: '70%'
    }
  });
});
</script>
@endpush
</div>
@endsection
