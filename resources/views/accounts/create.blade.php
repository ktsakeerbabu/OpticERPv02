@extends('layouts.app')
@section('title','Create Account')
@section('content')
<div class="page-header">
  <div>
    <div class="page-title">➕ Create Account</div>
    <div class="page-sub">Add a new account to your Chart of Accounts</div>
  </div>
  <div class="page-actions">
    <a href="{{ route('accounts.index') }}" class="btn btn-ghost btn-sm">Back to List</a>
  </div>
</div>

<div class="card card-pad" style="max-width: 600px;">
  <form action="{{ route('accounts.store') }}" method="POST">
    @csrf
    
    <div class="field">
      <label>Account Name</label>
      <input type="text" name="name" placeholder="e.g., Salaries & Wages" required>
      @error('name')<span class="badge badge-red">{{ $message }}</span>@enderror
    </div>

    <div class="input-group">
      <div class="field">
        <label>Account Code</label>
        <input type="text" name="code" placeholder="e.g., 5210" required>
        @error('code')<span class="badge badge-red">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label>Base Currency</label>
        <select name="currency" required>
          @php
            $commonCurrencies = ['QAR' => 'QAR - Qatari Riyal', 'USD' => 'USD - US Dollar', 'EUR' => 'EUR - Euro', 'GBP' => 'GBP - British Pound', 'INR' => 'INR - Indian Rupee', 'AED' => 'AED - UAE Dirham'];
            if (!isset($commonCurrencies[$baseCurrency])) {
                $commonCurrencies[$baseCurrency] = $baseCurrency;
            }
          @endphp
          @foreach($commonCurrencies as $code => $label)
            <option value="{{ $code }}" {{ $baseCurrency == $code ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
        @error('currency')<span class="badge badge-red">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="input-group">
      <div class="field">
        <label>Account Type</label>
        <select name="type" required>
          <option value="asset">Asset</option>
          <option value="liability">Liability</option>
          <option value="equity">Equity</option>
          <option value="revenue">Revenue</option>
          <option value="expense">Expense</option>
        </select>
        @error('type')<span class="badge badge-red">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label>Account Subtype</label>
        <input type="text" name="subtype" placeholder="e.g., Current Asset">
        @error('subtype')<span class="badge badge-red">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="field">
      <label>Parent Account (Optional)</label>
      <select name="parent_id">
        <option value="">No Parent (Root Account)</option>
        @foreach($parents as $parent)
          <option value="{{ $parent->id }}">[{{ $parent->code }}] {{ $parent->name }}</option>
        @endforeach
      </select>
      @error('parent_id')<span class="badge badge-red">{{ $message }}</span>@enderror
    </div>

    <div style="margin-top: 24px;">
      <button type="submit" class="btn btn-primary">Create Account</button>
      <a href="{{ route('accounts.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
  $(document).ready(function() {
    $('select').select2();
  });
</script>
@endpush