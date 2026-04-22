@extends('layouts.app')
@section('title', 'Sales Report By Collection')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Sales Report By Collection</h1>
        <p class="page-sub">Breakdown of payments collected by method</p>
    </div>
</div>

<x-report-filter-panel :branches="$branches" />

<div class="kpi-grid animate-in">
    <div class="kpi-card" style="--kpi-color:var(--c-green); --kpi-bg:var(--c-green-l);">
        <div class="kpi-header"><div class="kpi-icon">💵</div></div>
        <div class="kpi-value">QR {{ number_format($collections->cash ?? 0, 2) }}</div>
        <div class="kpi-label">Cash Collections</div>
    </div>
    <div class="kpi-card" style="--kpi-color:var(--c-primary); --kpi-bg:var(--c-primary-l);">
        <div class="kpi-header"><div class="kpi-icon">💳</div></div>
        <div class="kpi-value">QR {{ number_format($collections->card ?? 0, 2) }}</div>
        <div class="kpi-label">Card Collections</div>
    </div>
    <div class="kpi-card" style="--kpi-color:var(--c-teal); --kpi-bg:var(--c-teal-l);">
        <div class="kpi-header"><div class="kpi-icon">🏥</div></div>
        <div class="kpi-value">QR {{ number_format($collections->insurance ?? 0, 2) }}</div>
        <div class="kpi-label">Insurance Collections</div>
    </div>
    <div class="kpi-card" style="--kpi-color:var(--c-orange); --kpi-bg:var(--c-orange-l);">
        <div class="kpi-header"><div class="kpi-icon">🏛️</div></div>
        <div class="kpi-value">QR {{ number_format($collections->bank ?? 0, 2) }}</div>
        <div class="kpi-label">Bank Collections</div>
    </div>
</div>

<div class="card animate-in" style="margin-top:20px;">
    <div class="card-pad">
        <h3 class="section-title">Collection Summary</h3>
        <div class="table-wrap">
            <table class="erp-table">
                <thead>
                    <tr>
                        <th>Payment Method</th>
                        <th style="text-align:right;">Total Amount Collected</th>
                        <th style="text-align:right;">Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $total = ($collections->total ?? 1) ?: 1; 
                        $methods = [
                            ['label' => 'Cash', 'value' => $collections->cash ?? 0, 'icon' => '💵'],
                            ['label' => 'Card', 'value' => $collections->card ?? 0, 'icon' => '💳'],
                            ['label' => 'Bank', 'value' => $collections->bank ?? 0, 'icon' => '🏛️'],
                            ['label' => 'Insurance', 'value' => $collections->insurance ?? 0, 'icon' => '🏥'],
                            ['label' => 'Gift / Other', 'value' => $collections->gift ?? 0, 'icon' => '🎁'],
                        ];
                    @endphp
                    @foreach($methods as $m)
                    <tr>
                        <td>{{ $m['icon'] }} {{ $m['label'] }}</td>
                        <td style="text-align:right; font-weight:700;">QR {{ number_format($m['value'], 2) }}</td>
                        <td style="text-align:right;">
                            <div style="display:flex; align-items:center; gap:10px; justify-content:flex-end;">
                                <div class="progress-bar" style="width:100px;"><div class="progress-fill" style="width:{{ ($m['value'] / $total) * 100 }}%;"></div></div>
                                <span>{{ number_format(($m['value'] / $total) * 100, 1) }}%</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:var(--bg); font-weight:700;">
                        <td>TOTAL COLLECTIONS</td>
                        <td style="text-align:right; color:var(--c-green);">QR {{ number_format($collections->total ?? 0, 2) }}</td>
                        <td style="text-align:right;">100%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
