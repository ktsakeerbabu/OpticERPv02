@extends('layouts.app')
@section('title','Products')

@section('content')
<div class="page-header">
  <div>
    <div class="page-title">👓 Products</div>
    <div class="page-sub">Frames, lenses, contact lenses &amp; accessories</div>
  </div>
  <div style="display:flex;gap:8px;">
    <a href="{{ route('product-categories.index') }}" class="btn btn-ghost btn-sm">Categories</a>
    <a href="{{ route('brands.index') }}" class="btn btn-ghost btn-sm">Brands</a>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="erp-table erp-datatable">
      <thead>
        <tr>
          <th>SKU</th>
          <th>Name</th>
          <th>Category</th>
          <th>Brand</th>
          <th>Type</th>
          <th style="text-align:right;">Purchase</th>
          <th style="text-align:right;">Selling</th>
          <th>Status</th>
          <th style="width:80px;text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $p)
        <tr>
          <td><span style="font-family:monospace;font-size:12px;background:var(--bg);padding:2px 8px;border-radius:6px;">{{ $p->sku }}</span></td>
          <td style="font-weight:600;">
            <div>{{ $p->name }}</div>
            @if($p->barcode)<div style="font-size:11px;color:var(--text-3);">🔖 {{ $p->barcode }}</div>@endif
          </td>
          <td>{{ $p->category?->name ?? '—' }}</td>
          <td>{{ $p->brand?->name ?? '—' }}</td>
          <td>
            @php $tc=match($p->type??''){
              'frame'=>'badge-blue','lens'=>'badge-teal','contact_lens'=>'badge-orange',default=>'badge-gray'}; @endphp
            <span class="badge {{ $tc }}">{{ ucwords(str_replace('_',' ',$p->type??'—')) }}</span>
          </td>
          <td style="text-align:right;">QR {{ number_format($p->purchase_price,2) }}</td>
          <td style="text-align:right;font-weight:700;color:var(--c-primary-d);">QR {{ number_format($p->selling_price,2) }}</td>
          <td>
            <span class="badge {{ $p->is_active ? 'badge-green' : 'badge-red' }}">{{ $p->is_active ? 'Active' : 'Inactive' }}</span>
          </td>
          <td style="text-align:center;">
            <form action="{{ route('products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product? This will also remove its stock records.');" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--c-red);padding:4px 8px;">🗑️</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="padding:16px;">{{ $products->links() }}</div>
</div>
@endsection
