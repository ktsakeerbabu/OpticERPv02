@extends('layouts.app')
@section('title', 'Record Expense')

@section('content')
<div class="page-header animate-in">
    <div>
        <div class="page-title">Record New Expense</div>
        <div class="page-sub">Enter the details of the business cost</div>
    </div>
    <a href="{{ route('expenses.index') }}" class="btn btn-ghost btn-sm">← Back to List</a>
</div>

<div style="max-width: 600px; margin: 0 auto;" class="animate-in">
    <div class="card card-pad">
        <form action="{{ route('expenses.store') }}" method="POST">
            @csrf
            <div class="field">
                <label>Branch</label>
                <select name="branch_id" class="select2" required>
                    @foreach($branches as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="input-group">
                <div class="field">
                    <label>Expense Account</label>
                    <select name="account_id" class="select2" required>
                        @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}">[{{ $acc->code }}] {{ $acc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Amount (QR)</label>
                    <input type="number" name="amount" step="0.01" placeholder="0.00" required>
                </div>
            </div>

            <div class="field">
                <label>Expense Date</label>
                <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="field">
                <label>Description / Note</label>
                <textarea name="description" rows="3" placeholder="Reference No, Supplier, etc."></textarea>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-primary" style="width: 100%;">Save Expense Entry</button>
            </div>
        </form>
    </div>
</div>
@endsection
