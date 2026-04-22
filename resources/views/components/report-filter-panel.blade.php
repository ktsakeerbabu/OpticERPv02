<div class="card animate-in" style="margin-bottom:20px;">
    <div class="card-pad">
        <form method="GET" action="{{ url()->current() }}" id="filterForm">
            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:15px;">
                {{-- Date Range --}}
                <div class="field">
                    <label>From Date</label>
                    <input type="date" name="from" value="{{ request('from') }}">
                </div>
                <div class="field">
                    <label>To Date</label>
                    <input type="date" name="to" value="{{ request('to') }}">
                </div>

                {{-- Preset Date Ranges (JS handled) --}}
                <div class="field">
                    <label>Presets</label>
                    <select id="datePreset" onchange="applyPreset(this.value)">
                        <option value="">Select Preset</option>
                        <option value="today">Today</option>
                        <option value="yesterday">Yesterday</option>
                        <option value="this_week">This Week</option>
                        <option value="this_month">This Month</option>
                        <option value="last_month">Last Month</option>
                    </select>
                </div>

                {{-- Branch --}}
                @if(isset($branches))
                <div class="field">
                    <label>Branch</label>
                    <select name="branch_id" class="select2">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                {{-- Payment Method --}}
                <div class="field">
                    <label>Payment Method</label>
                    <select name="payment_type">
                        <option value="">All Methods</option>
                        <option value="cash" {{ request('payment_type') == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="card" {{ request('payment_type') == 'card' ? 'selected' : '' }}>Card</option>
                        <option value="insurance" {{ request('payment_type') == 'insurance' ? 'selected' : '' }}>Insurance</option>
                        <option value="bank" {{ request('payment_type') == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                    </select>
                </div>

                {{-- Extra Dynamic Filters based on props --}}
                {{ $slot }}
            </div>

            <div style="display:flex; justify-content: space-between; align-items:center; margin-top:15px; border-top:1px solid var(--border); padding-top:15px;">
                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                    <a href="{{ url()->current() }}" class="btn btn-ghost">Reset</a>
                </div>
                <div style="display:flex; gap:10px;">
                    <button type="button" class="btn btn-teal" onclick="window.print()">Print Report</button>
                    <button type="button" class="btn btn-green" onclick="exportExcel()">Excel</button>
                    <button type="button" class="btn btn-red" onclick="exportPDF()">PDF</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function applyPreset(preset) {
    const from = document.querySelector('input[name="from"]');
    const to = document.querySelector('input[name="to"]');
    const now = new Date();
    
    if (preset === 'today') {
        const d = now.toISOString().split('T')[0];
        from.value = d; to.value = d;
    } else if (preset === 'yesterday') {
        const d = new Date(now.setDate(now.getDate() - 1)).toISOString().split('T')[0];
        from.value = d; to.value = d;
    } else if (preset === 'this_week') {
        const first = new Date(now.setDate(now.getDate() - now.getDay())).toISOString().split('T')[0];
        const last = new Date(now.setDate(now.getDate() - now.getDay() + 6)).toISOString().split('T')[0];
        from.value = first; to.value = last;
    } else if (preset === 'this_month') {
        from.value = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().split('T')[0];
        to.value = new Date(now.getFullYear(), now.getMonth() + 1, 0).toISOString().split('T')[0];
    } else if (preset === 'last_month') {
        from.value = new Date(now.getFullYear(), now.getMonth() - 1, 1).toISOString().split('T')[0];
        to.value = new Date(now.getFullYear(), now.getMonth(), 0).toISOString().split('T')[0];
    }
}

function exportExcel() {
    alert('Exporting to Excel... (Feature being implemented)');
    // In a real app, this would redirect to an export route with current filters
}

function exportPDF() {
    alert('Exporting to PDF... (Feature being implemented)');
}
</script>
