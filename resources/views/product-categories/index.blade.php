@extends('layouts.app')
@section('title','Product Categories')
@section('content')
<div class="page-header">
    <div><div class="page-title">📂 Product Categories</div></div>
    <div style="display:flex;gap:10px;">
        <button type="button" onclick="document.getElementById('modal-add-category').style.display='flex'" class="btn btn-primary">+ Add Category</button>
        <a href="{{ route('products.create') }}" class="btn btn-ghost btn-sm">Add Product</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;">
  @foreach($categories as $c)
  <div class="card card-pad" style="text-align:center;">
    <div style="font-size:32px;margin-bottom:8px;">{{ match(strtolower($c->name)){'frames'=>'👓','lenses'=>'🔬','contact lenses'=>'👁','reading glasses'=>'🔭','accessories'=>'🎒',default=>'📦'} }}</div>
    <div style="font-family:var(--font-display);font-weight:700;font-size:15px;margin-bottom:4px;">{{ $c->name }}</div>
    <span class="badge badge-blue">{{ $c->products_count ?? $c->products()->count() }} products</span>
  </div>
  @endforeach
</div>

{{-- Add Category Modal --}}
<div id="modal-add-category" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
    <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:400px;padding:24px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <div style="font-family:var(--font-display);font-size:18px;font-weight:700;">📂 Add New Category</div>
            <button type="button" onclick="document.getElementById('modal-add-category').style.display='none'" style="font-size:24px;color:var(--text-3);">&times;</button>
        </div>
        <form method="post" action="{{ route('product-categories.store') }}">
            @csrf
            <div class="field">
                <label>Category Name *</label>
                <input type="text" name="name" placeholder="e.g. Designer Lenses" required autofocus>
            </div>
            <div style="display:flex;gap:10px;margin-top:20px;">
                <button type="button" onclick="document.getElementById('modal-add-category').style.display='none'" class="btn btn-ghost" style="flex:1;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">Save Category</button>
            </div>
        </form>
    </div>
</div>
@endsection
