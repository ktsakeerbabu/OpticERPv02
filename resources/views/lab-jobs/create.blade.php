@extends('layouts.app')
@section('title','New Lab Job')

@section('content')
<div class="page-header">
  <div><div class="page-title">🔬 New Lab Job</div></div>
  <a href="{{ route('lab-jobs.index') }}" class="btn btn-ghost btn-sm">← Back</a>
</div>

<div style="max-width:680px;">
  <div class="card card-pad">
    <form method="post" action="{{ route('lab-jobs.store') }}">
      @csrf
      <div class="section-title">Job Details</div>
      <div class="input-group">
        <div class="field">
          <label>Branch *</label>
          <select name="branch_id" class="select2" required>
            <option value="">Select branch</option>
            @foreach($branches as $b)
            <option value="{{ $b->id }}" @selected(old('branch_id')==$b->id)>{{ $b->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label>Customer</label>
          <select name="customer_id" class="select2">
            <option value="">— Walk-in —</option>
            @foreach($customers as $c)
            <option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->name }} {{ $c->phone ? '('.$c->phone.')' : '' }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="input-group">
        <div class="field">
          <label>Assign Technician</label>
          <select name="technician_id" class="select2">
            <option value="">— Unassigned —</option>
            @foreach($technicians as $t)
            <option value="{{ $t->id }}" @selected(old('technician_id')==$t->id)>{{ $t->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label>Status *</label>
          <select name="status">
            <option value="received"      @selected(old('status','received')=='received')>📥 Received</option>
            <option value="in_lab"        @selected(old('status')=='in_lab')>🔬 In Lab</option>
            <option value="lens_cutting"  @selected(old('status')=='lens_cutting')>✂️ Lens Cutting</option>
            <option value="assembly"      @selected(old('status')=='assembly')>🔧 Assembly</option>
            <option value="quality_check" @selected(old('status')=='quality_check')>✅ Quality Check</option>
            <option value="ready"         @selected(old('status')=='ready')>🟢 Ready</option>
            <option value="delivered"     @selected(old('status')=='delivered')>📦 Delivered</option>
          </select>
        </div>
      </div>

      <div class="divider"></div>
      <div class="section-title">Schedule</div>
      <div class="input-group">
        <div class="field">
          <label>Received Date</label>
          <input type="date" name="received_date" value="{{ old('received_date', date('Y-m-d')) }}">
        </div>
        <div class="field">
          <label>Due Date</label>
          <input type="date" name="due_date" value="{{ old('due_date') }}">
        </div>
      </div>

      <div class="divider"></div>
      <div class="section-title">Specifications</div>
      <div class="input-group">
        <div class="field">
          <label>Frame Type</label>
          <input type="text" name="frame_type" value="{{ old('frame_type') }}" placeholder="e.g. Full Rim, Metal">
        </div>
        <div class="field">
          <label>Lens Type</label>
          <input type="text" name="lens_type" value="{{ old('lens_type') }}" placeholder="e.g. Progressive 1.67 AR">
        </div>
      </div>
      <div class="field">
        <label>Special Instructions</label>
        <textarea name="instructions" rows="3" placeholder="Any special instructions for the lab technician…">{{ old('instructions') }}</textarea>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
        <a href="{{ route('lab-jobs.index') }}" class="btn btn-ghost">Cancel</a>
        <button type="submit" class="btn btn-primary">✓ Create Lab Job</button>
      </div>
    </form>
  </div>
</div>
@endsection
