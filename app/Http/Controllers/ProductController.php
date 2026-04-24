<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Brand;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'brand')->latest()->paginate(25);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = ProductCategory::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        return view('products.create', compact('categories', 'brands', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => ['required', 'string', 'max:255'],
            'name_ar'             => ['nullable', 'string', 'max:255'],
            'sku'                 => ['required', 'string', 'max:100', 'unique:products,sku'],
            'barcode'             => ['nullable', 'string', 'max:100', 'unique:products,barcode'],
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'brand_id'            => ['nullable', 'exists:brands,id'],
            'supplier_id'         => ['nullable', 'exists:suppliers,id'],
            'type'                => ['required', 'in:frame,lens,contact_lens,accessory,other'],
            'purchase_price'      => ['required', 'numeric', 'min:0'],
            'selling_price'       => ['required', 'numeric', 'min:0'],
            'tax_percent'         => ['nullable', 'numeric', 'min:0'],
            'is_active'           => ['boolean'],
            'description'         => ['nullable', 'string'],
        ]);

        Product::create($validated);
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    private function generateSku(string $name): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 3));
        if (!$prefix) {
            $prefix = 'PRD';
        }

        $seq = (Product::max('id') ?? 0) + 1;
        $sku = $prefix . '-' . str_pad((string)$seq, 6, '0', STR_PAD_LEFT);
        while (Product::where('sku', $sku)->exists()) {
            $seq++;
            $sku = $prefix . '-' . str_pad((string)$seq, 6, '0', STR_PAD_LEFT);
        }

        return $sku;
    }

    public function show(Product $product)
    {
        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        $categories = \App\Models\ProductCategory::orderBy('name')->get();
        $brands     = \App\Models\Brand::orderBy('name')->get();
        $suppliers  = \App\Models\Supplier::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories', 'brands', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'                => ['required', 'string', 'max:255'],
            'name_ar'             => ['nullable', 'string', 'max:255'],
            'sku'                 => ['required', 'string', 'max:100', 'unique:products,sku,' . $product->id],
            'barcode'             => ['nullable', 'string', 'max:100', 'unique:products,barcode,' . $product->id],
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'brand_id'            => ['nullable', 'exists:brands,id'],
            'supplier_id'         => ['nullable', 'exists:suppliers,id'],
            'type'                => ['required', 'in:frame,lens,contact_lens,accessory,other'],
            'purchase_price'      => ['required', 'numeric', 'min:0'],
            'selling_price'       => ['required', 'numeric', 'min:0'],
            'tax_percent'         => ['nullable', 'numeric', 'min:0'],
            'is_active'           => ['boolean'],
            'description'         => ['nullable', 'string'],
        ]);

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Delete related stock records first
        \App\Models\BranchProductStock::where('product_id', $product->id)->delete();
        
        $product->delete();
        
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
