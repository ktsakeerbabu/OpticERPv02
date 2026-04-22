@extends('layouts.app')
@section('title','Edit Account')
@section('content')
<div class="page-header">
  <div>
    <div class="page-title">✏️ Edit Account: {{ $account->name }}</div>
    <div class="page-sub">Update account configuration</div>
  </div>
  <div class="page-actions">
    <a href="{{ route('accounts.show', $account) }}" class="btn btn-ghost btn-sm">View Details</a>
    <a href="{{ route('accounts.index') }}" class="btn btn-ghost btn-sm">Back to List</a>
  </div>
</div>

<div class="card card-pad" style="max-width: 600px;">
  <form action="{{ route('accounts.update', $account) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="field">
      <label>Account Name</label>
      <input type="text" name="name" value="{{ old('name', $account->name) }}" required>
      @error('name')<span class="badge badge-red">{{ $message }}</span>@enderror
    </div>

    <div class="input-group">
      <div class="field">
        <label>Account Code</label>
        <input type="text" name="code" value="{{ old('code', $account->code) }}" required>
        @error('code')<span class="badge badge-red">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label>Base Currency</label>
        <select name="currency" required>
          @php
            $commonCurrencies = ['QAR' => 'QAR - Qatari Riyal', 'USD' => 'USD - US Dollar', 'EUR' => 'EUR - Euro', 'GBP' => 'GBP - British Pound', 'INR' => 'INR - Indian Rupee', 'AED' => 'AED - UAE Dirham'];
            $currentCurrency = old('currency', $account->currency);
            if (!isset($commonCurrencies[$currentCurrency])) {
                $commonCurrencies[$currentCurrency] = $currentCurrency;
            }
            if (!isset($commonCurrencies[$baseCurrency])) {
                $commonCurrencies[$baseCurrency] = $baseCurrency;
            }
          @endphp
          @foreach($commonCurrencies as $code => $label)
            <option value="{{ $code }}" {{ $currentCurrency == $code ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
        @error('currency')<span class="badge badge-red">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="input-group">
      <div class="field">
        <label>Account Type</label>
        <select name="type" required>
          @foreach(['asset','liability','equity','revenue','expense'] as $type)
            <option value="{{ $type }}" {{ old('type', $account->type) == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
          @endforeach
        </select>
        @error('type')<span class="badge badge-red">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label>Account Subtype</label>
        <input type="text" name="subtype" value="{{ old('subtype', $account->subtype) }}">
        @error('subtype')<span class="badge badge-red">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="field">
      <label>Parent Account (Optional)</label>
      <select name="parent_id">
        <option value="">No Parent (Root Account)</option>
        @foreach($parents as $parent)
          <option value="{{ $parent->id }}" {{ old('parent_id', $account->parent_id) == $parent->id ? 'selected' : '' }}>[{{ $parent->code }}] {{ $parent->name }}</option>
        @endforeach
      </select>
      @error('parent_id')<span class="badge badge-red">{{ $message }}</span>@enderror
    </div>

    <div class="field">
      <label>Status</label>
      <div style="display:flex;gap:20px;margin-top:8px;">
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
          <input type="radio" name="is_active" value="1" {{ old('is_active', $account->is_active) ? 'checked' : '' }}>
          <span>Active</span>
        </label>
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
          <input type="radio" name="is_active" value="0" {{ !old('is_active', $account->is_active) ? 'checked' : '' }}>
          <span>Inactive</span>
        </label>
      </div>
      @error('is_active')<span class="badge badge-red">{{ $message }}</span>@enderror
    </div>

    <div style="margin-top: 24px;">
      <button type="submit" class="btn btn-primary">Update Account</button>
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