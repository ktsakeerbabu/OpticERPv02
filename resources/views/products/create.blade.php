@extends('layouts.app')
@section('title','Add Product')

@section('content')
<div class="page-header">
  <div><div class="page-title">👓 Add Product</div></div>
  <a href="{{ route('products.index') }}" class="btn btn-ghost btn-sm">← Back</a>
</div>

<div style="max-width:700px;">
  <div class="card card-pad">
    <form method="post" action="{{ route('products.store') }}">
      @csrf

      <div class="input-group">
        <div class="field">
          <label>Product Name (English) *</label>
          <input type="text" name="name" id="product-name" value="{{ old('name') }}" placeholder="e.g. Ray-Ban Aviator" required>
        </div>
        <div class="field">
          <label>Product Name (Arabic)</label>
          <div style="display:flex;gap:4px;">
            <input type="text" name="name_ar" id="product-name-ar" value="{{ old('name_ar') }}" placeholder="الاسم بالعربية" dir="rtl" style="flex:1;">
            <button type="button" class="btn btn-ghost btn-sm" id="btn-translate" title="Auto-translate from English">🌐</button>
          </div>
        </div>
      </div>
      <div class="input-group">
        <div class="field">
          <label>SKU *</label>
          <div style="display:flex;gap:6px;align-items:center;">
            <input type="text" name="sku" id="sku-input" value="{{ old('sku') }}" placeholder="Auto or manual SKU" style="flex:1;">
            <button type="button" class="btn btn-ghost btn-sm" id="btn-generate-sku" title="Generate SKU">↻</button>
          </div>
          <label style="margin-top:6px;display:inline-flex;align-items:center;gap:6px;font-size:11px;color:var(--text-3);text-transform:none;letter-spacing:0;">
            <input type="checkbox" id="auto-sku-toggle" checked> Auto-generate from product name
          </label>
        </div>
      </div>
      <div class="input-group">
        <div class="field">
          <label>Barcode</label>
          <div style="display:flex;gap:4px;">
            <input type="text" name="barcode" id="barcode-input" value="{{ old('barcode') }}" placeholder="Scan or enter barcode" style="flex:1;">
            <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('barcode-input').value = Math.floor(Math.random() * 899999999999 + 100000000000)" style="padding:0 8px;font-size:16px;" title="Auto Generate">↻</button>
          </div>
        </div>
      </div>
      <div class="input-group">
        <div class="field">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
            <label style="margin-bottom:0;">Category *</label>
            <button type="button" onclick="openQuickAdd('category')" style="font-size:10px;color:var(--c-primary);font-weight:700;">+ QUICK ADD</button>
          </div>
          <select name="product_category_id" id="sel-category" class="select2" required>
            <option value="">Select category</option>
            @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(old('product_category_id')==$c->id)>{{ $c->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
            <label style="margin-bottom:0;">Brand</label>
            <button type="button" onclick="openQuickAdd('brand')" style="font-size:10px;color:var(--c-primary);font-weight:700;">+ QUICK ADD</button>
          </div>
          <select name="brand_id" id="sel-brand" class="select2">
            <option value="">— No Brand —</option>
            @foreach($brands as $b)
            <option value="{{ $b->id }}" @selected(old('brand_id')==$b->id)>{{ $b->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="field">
        <label>Supplier</label>
        <select name="supplier_id" class="select2">
          <option value="">— Select Supplier —</option>
          @foreach($suppliers as $s)
          <option value="{{ $s->id }}" @selected(old('supplier_id')==$s->id)>{{ $s->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="divider"></div>
      <div class="section-title">Product Details</div>
      <div class="input-group">
        <div class="field">
          <label>Type *</label>
          <select name="type" required>
            @foreach(['frame'=>'Frame','lens'=>'Lens','contact_lens'=>'Contact Lens','reading_glasses'=>'Reading Glasses','accessory'=>'Accessory'] as $value => $label)
            <option value="{{ $value }}" @selected(old('type', 'frame') === $value)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label>Model</label>
          <input type="text" name="model" value="{{ old('model') }}" placeholder="e.g. RB3025">
        </div>
      </div>
      <div class="input-group">
        <div class="field">
          <label>Color</label>
          <input type="text" name="color" value="{{ old('color') }}" placeholder="e.g. Black">
        </div>
        <div class="field">
          <label>Size</label>
          <input type="text" name="size" value="{{ old('size') }}" placeholder="e.g. 58">
        </div>
      </div>

      <div class="divider"></div>
      <div class="section-title">Pricing</div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:12px;">
        <div class="field">
          <label>Purchase Price</label>
          <input type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price',0) }}" min="0">
        </div>
        <div class="field">
          <label>Selling Price</label>
          <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price',0) }}" min="0">
        </div>
        <div class="field">
          <label>Min Stock Alert</label>
          <input type="number" name="min_stock_alert" value="{{ old('min_stock_alert',0) }}" min="0">
        </div>
        <div class="field">
          <label>Opening Quantity</label>
          <input type="number" name="quantity" value="{{ old('quantity',0) }}" min="0" step="1">
        </div>
      </div>
      <div class="field">
        <label>Opening Stock Branch</label>
        <select name="branch_id">
          <option value="">First active branch (default)</option>
          @foreach($branches as $branch)
          <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->name }}{{ $branch->code ? ' ('.$branch->code.')' : '' }}</option>
          @endforeach
        </select>
        <small style="color:var(--text-3);">Opening quantity is added to this branch. Leave blank to use the first active branch.</small>
      </div>
      <div class="input-group">
        <div class="field">
          <label>Tax %</label>
          <input type="number" step="0.01" name="tax_percent" value="{{ old('tax_percent',0) }}" min="0">
        </div>
        <div class="field">
          <label>Status</label>
          <select name="is_active">
            <option value="1" @selected(old('is_active', 1) == 1)>Active</option>
            <option value="0" @selected(old('is_active') === '0')>Inactive</option>
          </select>
        </div>
      </div>

      <div class="field">
        <label>Description</label>
        <textarea name="description" rows="2" placeholder="Optional product notes…">{{ old('description') }}</textarea>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
        <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancel</a>
        <button type="submit" class="btn btn-primary">✓ Save Product</button>
      </div>
    </form>
  </div>
</div>
@endsection

{{-- Quick Add Modals --}}
<div id="modal-quick-add" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
    <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:400px;padding:24px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <div style="font-family:var(--font-display);font-size:18px;font-weight:700;" id="qa-title">Add New</div>
            <button type="button" onclick="closeQuickAdd()" style="font-size:24px;color:var(--text-3);">&times;</button>
        </div>
        <form id="form-quick-add">
            @csrf
            <input type="hidden" id="qa-type">
            <div class="field">
                <label id="qa-label">Name *</label>
                <input type="text" id="qa-name" required>
            </div>
            <div style="display:flex;gap:10px;margin-top:20px;">
                <button type="button" onclick="closeQuickAdd()" class="btn btn-ghost" style="flex:1;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">Save</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function buildSkuFromName(name) {
    const cleaned = (name || '').replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
    const prefix = cleaned.substring(0, 3) || 'PRD';
    const rand = Math.floor(1000 + Math.random() * 9000);
    return `${prefix}-${rand}`;
}

function applySkuAuto() {
    const auto = document.getElementById('auto-sku-toggle').checked;
    const sku = document.getElementById('sku-input');
    const name = document.getElementById('product-name').value;
    if (auto && !sku.value.trim()) {
        sku.value = buildSkuFromName(name);
    }
}

document.getElementById('btn-generate-sku').addEventListener('click', function() {
    const name = document.getElementById('product-name').value;
    document.getElementById('sku-input').value = buildSkuFromName(name);
});

document.getElementById('btn-translate').addEventListener('click', function() {
    const name = document.getElementById('product-name').value;
    if (!name) return alert('Enter English name first');
    
    this.disabled = true;
    this.textContent = '...';
    
    fetch(`https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=ar&dt=t&q=${encodeURIComponent(name)}`)
        .then(res => res.json())
        .then(data => {
            if (data && data[0] && data[0][0]) {
                document.getElementById('product-name-ar').value = data[0][0][0];
            }
        })
        .catch(err => console.error(err))
        .finally(() => {
            this.disabled = false;
            this.textContent = '🌐';
        });
});
document.getElementById('product-name').addEventListener('input', function() {
    if (document.getElementById('auto-sku-toggle').checked) {
        document.getElementById('sku-input').value = buildSkuFromName(this.value);
    }
});
document.getElementById('auto-sku-toggle').addEventListener('change', applySkuAuto);
applySkuAuto();

function openQuickAdd(type) {
    const modal = document.getElementById('modal-quick-add');
    const title = document.getElementById('qa-title');
    const label = document.getElementById('qa-label');
    const typeInput = document.getElementById('qa-type');
    
    typeInput.value = type;
    if (type === 'brand') {
        title.textContent = '🏷️ Add New Brand';
        label.textContent = 'Brand Name *';
    } else {
        title.textContent = '📂 Add New Category';
        label.textContent = 'Category Name *';
    }
    
    modal.style.display = 'flex';
    document.getElementById('qa-name').focus();
}

function closeQuickAdd() {
    document.getElementById('modal-quick-add').style.display = 'none';
    document.getElementById('qa-name').value = '';
}

document.getElementById('form-quick-add').onsubmit = function(e) {
    e.preventDefault();
    const type = document.getElementById('qa-type').value;
    const name = document.getElementById('qa-name').value;
    const url = type === 'brand' ? '{{ route("brands.store") }}' : '{{ route("product-categories.store") }}';
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ name: name })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const selectId = type === 'brand' ? 'sel-brand' : 'sel-category';
            const select = $('#' + selectId);
            const newItem = type === 'brand' ? data.brand : data.category;
            
            const newOption = new Option(newItem.name, newItem.id, true, true);
            select.append(newOption).trigger('change');
            
            closeQuickAdd();
            showToast(newItem.name + ' added successfully!', 'success', '✅');
        } else {
            alert(data.message || 'Error adding ' + type);
        }
    })
    .catch(err => {
        console.error(err);
        alert('An unexpected error occurred.');
    });
};
</script>
@endpush
