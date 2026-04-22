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
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'type' => ['required', 'in:frame,lens,contact_lens,reading_glasses,accessory'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'min_stock_alert' => ['nullable', 'integer', 'min:0'],
        ]);
        $validated['barcode'] = $request->input('barcode');
        $validated['purchase_price'] = $validated['purchase_price'] ?? 0;
        $validated['selling_price'] = $validated['selling_price'] ?? 0;
        $validated['min_stock_alert'] = $validated['min_stock_alert'] ?? 0;
        $validated['is_active'] = true;
        $validated['sku'] = $validated['sku'] ?: $this->generateSku($validated['name']);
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

    public function show(string $id) { return redirect()->route('products.index'); }
    public function edit(string $id) { return redirect()->route('products.index'); }
    public function update(Request $request, string $id) { return redirect()->route('products.index'); }
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        
        // Delete related stock records first
        \App\Models\BranchProductStock::where('product_id', $product->id)->delete();
        
        $product->delete();
        
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
