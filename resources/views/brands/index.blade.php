@extends('layouts.app')
@section('title','Brands')
@section('content')
<div class="page-header">
    <div><div class="page-title">🏷️ Brands</div></div>
    <div style="display:flex;gap:10px;">
        <button type="button" onclick="document.getElementById('modal-add-brand').style.display='flex'" class="btn btn-primary">+ Add Brand</button>
        <a href="{{ route('products.create') }}" class="btn btn-ghost btn-sm">Add Product</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="erp-table erp-datatable">
            <thead>
                <tr>
                    <th>Brand Name</th>
                    <th style="text-align:right;">Products</th>
                </tr>
            </thead>
            <tbody>
                @foreach($brands as $b)
                <tr>
                    <td style="font-weight:600;">{{ $b->name }}</td>
                    <td style="text-align:right;">
                        <span class="badge badge-blue">{{ $b->products_count ?? $b->products()->count() }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Add Brand Modal --}}
<div id="modal-add-brand" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
    <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:400px;padding:24px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <div style="font-family:var(--font-display);font-size:18px;font-weight:700;">🏷️ Add New Brand</div>
            <button type="button" onclick="document.getElementById('modal-add-brand').style.display='none'" style="font-size:24px;color:var(--text-3);">&times;</button>
        </div>
        <form method="post" action="{{ route('brands.store') }}">
            @csrf
            <div class="field">
                <label>Brand Name *</label>
                <input type="text" name="name" placeholder="e.g. Ray-Ban" required autofocus>
            </div>
            <div style="display:flex;gap:10px;margin-top:20px;">
                <button type="button" onclick="document.getElementById('modal-add-brand').style.display='none'" class="btn btn-ghost" style="flex:1;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">Save Brand</button>
            </div>
        </form>
    </div>
</div>
@endsection
