@extends('layouts.app')
@section('title','Edit Product')

@section('content')
<div class="page-header">
  <div><div class="page-title">👓 Edit Product</div></div>
  <a href="{{ route('products.index') }}" class="btn btn-ghost btn-sm">← Back</a>
</div>

<div style="max-width:700px;">
  <div class="card card-pad">
    <form method="post" action="{{ route('products.update', $product) }}">
      @csrf
      @method('PUT')

      <div class="input-group">
        <div class="field">
          <label>Product Name (English) *</label>
          <input type="text" name="name" id="product-name" value="{{ old('name', $product->name) }}" placeholder="e.g. Ray-Ban Aviator" required>
        </div>
        <div class="field">
          <label>Product Name (Arabic)</label>
          <div style="display:flex;gap:4px;">
            <input type="text" name="name_ar" id="product-name-ar" value="{{ old('name_ar', $product->name_ar) }}" placeholder="الاسم بالعربية" dir="rtl" style="flex:1;">
            <button type="button" class="btn btn-ghost btn-sm" id="btn-translate" title="Auto-translate from English">🌐</button>
          </div>
        </div>
      </div>
      <div class="input-group">
        <div class="field">
          <label>SKU *</label>
          <div style="display:flex;gap:6px;align-items:center;">
            <input type="text" name="sku" id="sku-input" value="{{ old('sku', $product->sku) }}" placeholder="Auto or manual SKU" style="flex:1;">
            <button type="button" class="btn btn-ghost btn-sm" id="btn-generate-sku" title="Generate SKU">↻</button>
          </div>
        </div>
      </div>
      <div class="input-group">
        <div class="field">
          <label>Barcode</label>
          <div style="display:flex;gap:4px;">
            <input type="text" name="barcode" id="barcode-input" value="{{ old('barcode', $product->barcode) }}" placeholder="Scan or enter barcode" style="flex:1;">
            <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('barcode-input').value = Math.floor(Math.random() * 899999999999 + 100000000000)" style="padding:0 8px;font-size:16px;" title="Auto Generate">↻</button>
          </div>
        </div>
        <div class="field">
          <label>Type *</label>
          <select name="type">
            <option value="frame"         @selected(old('type', $product->type)=='frame')>👓 Frame</option>
            <option value="lens"          @selected(old('type', $product->type)=='lens')>🔬 Lens</option>
            <option value="contact_lens"  @selected(old('type', $product->type)=='contact_lens')>👁 Contact Lens</option>
            <option value="reading_glasses" @selected(old('type', $product->type)=='reading_glasses')>🔭 Reading Glasses</option>
            <option value="accessory"     @selected(old('type', $product->type)=='accessory')>🎒 Accessory</option>
            <option value="other"         @selected(old('type', $product->type)=='other')>📦 Other</option>
          </select>
        </div>
      </div>
      <div class="input-group">
        <div class="field">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
            <label style="margin-bottom:0;">Category *</label>
          </div>
          <select name="product_category_id" id="sel-category" class="select2" required>
            <option value="">Select category</option>
            @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(old('product_category_id', $product->product_category_id)==$c->id)>{{ $c->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
            <label style="margin-bottom:0;">Brand</label>
          </div>
          <select name="brand_id" id="sel-brand" class="select2">
            <option value="">— No Brand —</option>
            @foreach($brands as $b)
            <option value="{{ $b->id }}" @selected(old('brand_id', $product->brand_id)==$b->id)>{{ $b->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="field">
        <label>Supplier</label>
        <select name="supplier_id" class="select2">
          <option value="">— Select Supplier —</option>
          @foreach($suppliers as $s)
          <option value="{{ $s->id }}" @selected(old('supplier_id', $product->supplier_id)==$s->id)>{{ $s->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="divider"></div>
      <div class="section-title">Pricing & Status</div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
        <div class="field">
          <label>Purchase Price</label>
          <input type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" min="0">
        </div>
        <div class="field">
          <label>Selling Price</label>
          <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" min="0">
        </div>
        <div class="field">
          <label>Status</label>
          <select name="is_active">
            <option value="1" @selected(old('is_active', $product->is_active)==1)>Active</option>
            <option value="0" @selected(old('is_active', $product->is_active)==0)>Inactive</option>
          </select>
        </div>
      </div>

      <div class="field">
        <label>Description</label>
        <textarea name="description" rows="2" placeholder="Optional product notes…">{{ old('description', $product->description) }}</textarea>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
        <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancel</a>
        <button type="submit" class="btn btn-primary">✓ Update Product</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
function buildSkuFromName(name) {
    const cleaned = (name || '').replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
    const prefix = cleaned.substring(0, 3) || 'PRD';
    const rand = Math.floor(1000 + Math.random() * 9000);
    return `${prefix}-${rand}`;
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
</script>
@endpush
